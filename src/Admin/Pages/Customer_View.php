<?php
namespace TMT\CRM\Admin\Pages;

use TMT\CRM\Domain\Repositories\Customer_Repository;

class Customer_View
{
    public static function render(): void
    {
        if (!current_user_can('crm_read')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));

        $id = isset($_GET['id']) ? absint($_GET['id']) : 0;
        if (!$id) wp_die(__('Thiếu ID khách hàng.', 'tmt-crm'));

        global $wpdb;
        $repo = new Customer_Repository($wpdb);
        $row  = $repo->find($id);
        if (!$row) wp_die(__('Không tìm thấy khách hàng.', 'tmt-crm'));

        $title = sprintf(__('Khách hàng #%d', 'tmt-crm'), (int)$row['id']);
        $back  = admin_url('admin.php?page=tmt-crm');
        $edit  = admin_url('admin.php?page=tmt-crm&action=edit&id='.(int)$row['id']);

        $is_company = ($row['type'] === 'company');

        echo '<div class="wrap">';
        echo '<h1 class="wp-heading-inline">'.esc_html($title).'</h1>';
        echo ' <a href="'.esc_url($edit).'" class="page-title-action">'.esc_html__('Sửa', 'tmt-crm').'</a>';
        echo ' <a href="'.esc_url($back).'" class="page-title-action">'.esc_html__('Quay lại danh sách', 'tmt-crm').'</a>';
        echo '<hr class="wp-header-end" />';

        // ===== Thông tin cơ bản =====
        echo '<div class="card"><h2>'.esc_html__('Thông tin khách hàng', 'tmt-crm').'</h2>';
        echo '<table class="form-table" role="presentation"><tbody>';

        self::row(__('Loại khách','tmt-crm'), $is_company ? __('Khách công ty','tmt-crm') : __('Khách lẻ','tmt-crm'));
        self::row(__('Họ tên','tmt-crm'), $row['full_name']);
        self::row('Email', $row['email']);
        self::row(__('SĐT','tmt-crm'), $row['phone']);
        self::row(__('Nguồn','tmt-crm'), $row['source'] ?: '—');

        $owner = !empty($row['owner_user_id']) ? get_user_by('id', (int)$row['owner_user_id']) : null;
        self::row(__('Nhân viên phụ trách','tmt-crm'), $owner ? $owner->display_name : '—');

        self::row(__('Ghi chú','tmt-crm'), nl2br(esc_html($row['notes'] ?? '')) ?: '—');

        self::row(__('Cập nhật','tmt-crm'), esc_html(mysql2date('Y-m-d H:i', $row['updated_at'])));
        echo '</tbody></table></div>';

        // ===== Thông tin công ty (nếu là khách công ty) =====
        if ($is_company) {
            echo '<div class="card"><h2>'.esc_html__('Thông tin công ty', 'tmt-crm').'</h2>';
            echo '<table class="form-table" role="presentation"><tbody>';

            // Nếu bạn có bảng companies riêng, có thể hiển thị link qua company_id
            $companyTitle = $row['company_name'] ?: (!empty($row['company_id']) ? 'ID: '.(int)$row['company_id'] : '—');
            self::row(__('Công ty','tmt-crm'), $companyTitle);
            self::row(__('Mã số thuế','tmt-crm'), $row['company_tax_code'] ?: '—');
            self::row(__('Địa chỉ pháp lý','tmt-crm'), $row['company_registered_address'] ?: '—');

            echo '</tbody></table>';

            echo '<h3>'.esc_html__('Liên hệ & Kế toán', 'tmt-crm').'</h3>';
            echo '<table class="form-table" role="presentation"><tbody>';
            self::row(__('Người phụ trách kế toán','tmt-crm'), $row['acc_contact_name'] ?: '—');
            self::row(__('Email kế toán','tmt-crm'), $row['acc_contact_email'] ?: '—');
            self::row(__('SĐT kế toán','tmt-crm'), $row['acc_contact_phone'] ?: '—');
            echo '</tbody></table>';

            echo '<h3>'.esc_html__('Hóa đơn & Thuế', 'tmt-crm').'</h3>';
            echo '<table class="form-table" role="presentation"><tbody>';
            $invoiceMethod = ($row['invoice_method'] === 'giay') ? __('Hóa đơn giấy','tmt-crm') : __('Hóa đơn điện tử (PDF)','tmt-crm');
            self::row(__('Cách xuất HĐ','tmt-crm'), $invoiceMethod);
            self::row(__('Thuế suất mặc định','tmt-crm'), ($row['vat_rate_default'] !== null && $row['vat_rate_default'] !== '') ? (int)$row['vat_rate_default'].'%' : '—');
            self::row(__('Ghi chú HĐ','tmt-crm'), nl2br(esc_html($row['invoice_note'] ?? '')) ?: '—');
            echo '</tbody></table>';

            echo '<h3>'.esc_html__('Thanh toán & Công nợ', 'tmt-crm').'</h3>';
            echo '<table class="form-table" role="presentation"><tbody>';
            self::row(__('Điều khoản thanh toán','tmt-crm'), $row['payment_term'] ?: '—');
            self::row(__('Hạn mức tín dụng','tmt-crm'), isset($row['credit_limit']) ? number_format_i18n((int)$row['credit_limit']) : '—');
            echo '</tbody></table>';

            echo '<h3>'.esc_html__('Ngân hàng', 'tmt-crm').'</h3>';
            echo '<table class="form-table" role="presentation"><tbody>';
            self::row(__('Ngân hàng','tmt-crm'), $row['bank_name'] ?: '—');
            self::row(__('Chi nhánh','tmt-crm'), $row['bank_branch'] ?: '—');
            self::row(__('Số TK','tmt-crm'), $row['bank_account_no'] ?: '—');
            self::row(__('Chủ TK','tmt-crm'), $row['bank_account_holder'] ?: '—');
            echo '</tbody></table>';

            echo '<h3>'.esc_html__('Khác', 'tmt-crm').'</h3>';
            echo '<table class="form-table" role="presentation"><tbody>';
            self::row(__('Ngành nghề','tmt-crm'), $row['industry'] ?: '—');
            self::row('Website', $row['website'] ? '<a href="'.esc_url($row['website']).'" target="_blank" rel="noopener">'.esc_html($row['website']).'</a>' : '—');
            echo '</tbody></table>';

            echo '</div>';
        }

        // (Tuỳ chọn) Bạn có thể render thêm các khối: công nợ, hóa đơn, lịch sử đơn WooCommerce ở đây

        echo '</div>'; // .wrap
    }

    private static function row(string $label, string $value): void
    {
        echo '<tr>';
        echo '<th scope="row">'.esc_html($label).'</th>';
        echo '<td>'.($value !== '' ? wp_kses_post($value) : '—').'</td>';
        echo '</tr>';
    }
}
