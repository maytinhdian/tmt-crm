<?php
namespace TMT\CRM\Admin\Pages;

class Reports
{
    public static function render(): void
    {
        if (!current_user_can('crm_read')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));
        echo '<div class="wrap"><h1>'.esc_html__('Báo cáo', 'tmt-crm').'</h1>';
        echo '<p>'.esc_html__('Đang cập nhật...', 'tmt-crm').'</p></div>';
    }
}