<?php
namespace TMT\CRM\Admin;

class Admin
{
    public static function boot(): void
    {
        add_action('admin_menu', [self::class, 'menu']);
        add_action('admin_enqueue_scripts', [self::class, 'assets']);

        // CRUD Customer
        add_action('admin_post_tmt_crm_save_customer', [Pages\Customer_Edit::class, 'handle_save']);

        // Interactions
        add_action('admin_post_tmt_crm_add_interaction', [Pages\Interactions::class, 'handle_add']);
        add_action('admin_post_tmt_crm_toggle_task_done', [Pages\Interactions::class, 'handle_toggle_done']);
    }

    public static function menu(): void
    {
        add_menu_page(
            __('Khách hàng', 'tmt-crm'),
            __('Khách hàng', 'tmt-crm'),
            'crm_read',
            'tmt-crm',
            [Pages\Customers::class, 'render'],
            'dashicons-groups',
            30
        );
        add_submenu_page('tmt-crm', __('Tương tác', 'tmt-crm'), __('Tương tác', 'tmt-crm'), 'crm_read', 'tmt-crm-interactions', [Pages\Interactions::class, 'render']);
        add_submenu_page('tmt-crm', __('Báo cáo', 'tmt-crm'), __('Báo cáo', 'tmt-crm'), 'crm_read', 'tmt-crm-reports', [Pages\Reports::class, 'render']);
        add_submenu_page('tmt-crm', __('Cấu hình', 'tmt-crm'), __('Cấu hình', 'tmt-crm'), 'manage_options', 'tmt-crm-settings', [Pages\Settings::class, 'render']);
    }

    public static function assets(): void
    {
        // CSS
        wp_register_style('tmt-crm-admin', plugins_url('assets/css/admin.css', dirname(__FILE__, 2)), [], '0.1.0');
        wp_enqueue_style('tmt-crm-admin');
        // JS
        wp_register_script('tmt-crm-admin', plugins_url('assets/js/admin.js', dirname(__FILE__, 2)), ['jquery'], '0.1.0', true);
        wp_enqueue_script('tmt-crm-admin');
    }
}