<?php

namespace TMT\CRM\Integrations;

use TMT\CRM\Domain\Repositories\Customer_Repository;
use TMT\CRM\Domain\Repositories\Interaction_Repository;
use TMT\CRM\Domain\DTOs\CustomerDTO;
use WC_Order;

class WooCommerce
{
    // public static function boot(): void
    // {
    //     // Khi đơn được tạo xong (đã có ID)
    //     add_action('woocommerce_checkout_order_processed', [self::class, 'link_customer'], 10, 3);
    // }

        public static function boot(): void
    {
        // Checkout frontend
        add_action('woocommerce_checkout_order_processed', [self::class, 'link_customer'], 10, 3);

        // Tạo đơn từ Admin
        add_action('woocommerce_new_order', function ($order_id) {
            $order = function_exists('wc_get_order') ? wc_get_order($order_id) : null;
            if ($order) self::link_customer($order_id, [], $order);
        }, 20);

        // Lưu đơn trong Admin (backfill nếu thiếu)
        add_action('save_post_shop_order', function ($post_id, $post, $update) {
            if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
            if (!$update) return;
            $order = function_exists('wc_get_order') ? wc_get_order($post_id) : null;
            if ($order) self::link_customer($post_id, [], $order);
        }, 20, 3);
    }

    /**
     * Tạo/ghép khách rồi gắn vào đơn
     * @param int $order_id
     * @param array $posted_data
     * @param WC_Order $order
     */
       /** Gán customer cho order + log interaction */
    public static function link_customer($order_id, $posted_data, $order): void
    {
        if (!($order instanceof WC_Order)) return;

        // Nếu đã link rồi thì bỏ qua
        $existing = get_post_meta($order_id, '_tmt_crm_customer_id', true);
        if (!empty($existing)) return;

        $email = trim((string)$order->get_billing_email());
        $phone = trim((string)$order->get_billing_phone());
        $name  = trim($order->get_formatted_billing_full_name() ?: ($order->get_billing_first_name().' '.$order->get_billing_last_name()));

        global $wpdb;
        $crepo = new Customer_Repository($wpdb);

        // Match ưu tiên email, sau đó phone (dùng search để không phụ thuộc find_by_email)
        $found = null;
        if ($email) {
            $res = $crepo->search(['q' => $email], 1, 1);
            $found = $res['items'][0] ?? null;
        }
        if (!$found && $phone) {
            $res = $crepo->search(['q' => $phone], 1, 1);
            $found = $res['items'][0] ?? null;
        }

        if (!$found) {
            $default_owner = (int) get_option('tmt_crm_default_owner') ?: (get_current_user_id() ?: 1);
            $dto = new CustomerDTO(
                id: null,
                type: 'individual',
                company_id: null,
                full_name: $name ?: ($email ?: 'Khách ' . $order_id),
                email: $email ?: null,
                phone: $phone ?: null,
                source: 'WooCommerce',
                owner_user_id: $default_owner,
                wp_user_id: $order->get_user_id() ?: null,
                notes: 'Tự tạo từ đơn hàng #' . $order_id,
            );
            $customer_id = $crepo->create($dto);
        } else {
            $customer_id = (int)$found['id'];
        }

        // Gắn meta lên Order
        update_post_meta($order_id, '_tmt_crm_customer_id', $customer_id);

        // Log interaction
        $irepo = new Interaction_Repository($wpdb);
        $irepo->create([
            'customer_id' => $customer_id,
            'type'        => 'order',
            'content'     => 'Đơn hàng #' . $order_id . ' – Tổng: ' . wc_price($order->get_total()),
            'by_user_id'  => get_current_user_id() ?: $customer_id, // tạm lấy current user
            'due_at'      => null,
            'done_at'     => null,
        ]);
    }
}
