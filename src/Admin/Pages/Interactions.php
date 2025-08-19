<?php
namespace TMT\CRM\Admin\Pages;

use TMT\CRM\Domain\Repositories\Interaction_Repository;

class Interactions
{
    public static function render(): void
    {
        if (!current_user_can('crm_read')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));
        global $wpdb; $repo = new Interaction_Repository($wpdb);

        $customer_id = isset($_GET['customer_id']) ? absint($_GET['customer_id']) : 0;
        $type   = isset($_GET['type']) ? sanitize_key($_GET['type']) : '';
        $status = isset($_GET['status']) ? sanitize_key($_GET['status']) : '';

        echo '<div class="wrap"><h1>' . esc_html__('Tương tác', 'tmt-crm') . '</h1>';
        echo '<form method="get" style="margin:10px 0">';
        echo '<input type="hidden" name="page" value="tmt-crm-interactions" />';
        echo '<input type="number" name="customer_id" value="' . (int)$customer_id . '" placeholder="Customer ID" /> ';
        echo '<select name="type">';
        $types = ['' => '— Loại —','note' => 'Ghi chú','call' => 'Cuộc gọi','email' => 'Email','meeting' => 'Họp','task' => 'Nhắc việc'];
        foreach ($types as $k=>$v) printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($type,$k,false), esc_html__($v,'tmt-crm'));
        echo '</select> ';
        echo '<select name="status">';
        $stts = ['' => '— Trạng thái —','open' => 'Chưa xong','done' => 'Đã xong'];
        foreach ($stts as $k=>$v) printf('<option value="%s" %s>%s</option>', esc_attr($k), selected($status,$k,false), esc_html__($v,'tmt-crm'));
        echo '</select> ';
        submit_button(__('Lọc','tmt-crm'), 'secondary', '', false);
        echo '</form>';

        echo '<h2 class="title">' . esc_html__('Thêm ghi chú / nhắc việc', 'tmt-crm') . '</h2>';
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="tmt-crm-form" style="margin:1em 0">';
        echo '<input type="hidden" name="action" value="tmt_crm_add_interaction" />';
        wp_nonce_field('tmt_crm_add_interaction','tmt_crm_nonce');
        echo '<table class="form-table" role="presentation"><tbody>';
        echo '<tr><th><label for="customer_id_f">' . esc_html__('Khách ID', 'tmt-crm') . '</label></th><td>';
        printf('<input type="number" name="customer_id" id="customer_id_f" value="%d" required />', $customer_id);
        echo '</td></tr>';
        echo '<tr><th><label for="type_f">' . esc_html__('Loại', 'tmt-crm') . '</label></th><td>';
        echo '<select name="type" id="type_f">';
        foreach (['note'=>'Ghi chú','call'=>'Cuộc gọi','email'=>'Email','meeting'=>'Họp','task'=>'Nhắc việc'] as $k=>$v) printf('<option value="%s">%s</option>', esc_attr($k), esc_html__($v,'tmt-crm'));
        echo '</select></td></tr>';
        echo '<tr><th><label for="content">' . esc_html__('Nội dung', 'tmt-crm') . '</label></th><td><textarea name="content" id="content" rows="3" class="large-text"></textarea></td></tr>';
        echo '<tr><th><label for="due_at">' . esc_html__('Nhắc lúc', 'tmt-crm') . '</label></th><td><input type="datetime-local" name="due_at" id="due_at" /></td></tr>';
        echo '</tbody></table>';
        submit_button(__('Thêm tương tác','tmt-crm'));
        echo '</form>';

        $items = $repo->list(array_filter(['customer_id'=>$customer_id,'type'=>$type,'status'=>$status]));
        echo '<h2 class="title">' . esc_html__('Danh sách', 'tmt-crm') . '</h2>';
        echo '<table class="widefat striped"><thead><tr>';
        echo '<th>ID</th><th>' . esc_html__('Khách', 'tmt-crm') . '</th><th>' . esc_html__('Loại', 'tmt-crm') . '</th><th>' . esc_html__('Nội dung', 'tmt-crm') . '</th><th>Due</th><th>Done</th><th>' . esc_html__('Bởi', 'tmt-crm') . '</th><th></th>';
        echo '</tr></thead><tbody>';
        if ($items) {
            foreach ($items as $it) {
                $user = get_user_by('id', (int)$it['by_user_id']);
                $is_done = !empty($it['done_at']);
                $toggle_url = wp_nonce_url(admin_url('admin-post.php?action=tmt_crm_toggle_task_done&id='.(int)$it['id'].'&done='.($is_done?0:1)), 'tmt_crm_toggle_task_done');
                echo '<tr>';
                echo '<td>' . (int)$it['id'] . '</td>';
                echo '<td>#' . (int)$it['customer_id'] . '</td>';
                echo '<td>' . esc_html($it['type']) . '</td>';
                echo '<td>' . wp_kses_post(wp_trim_words($it['content'], 18)) . '</td>';
                echo '<td>' . esc_html($it['due_at'] ?: '—') . '</td>';
                echo '<td>' . esc_html($it['done_at'] ?: '—') . '</td>';
                echo '<td>' . ($user? esc_html($user->display_name) : '—') . '</td>';
                echo '<td>' . ($it['type']==='task' ? '<a class="button" href="'.$toggle_url.'">'.($is_done?esc_html__('Bỏ hoàn thành','tmt-crm'):esc_html__('Đánh dấu xong','tmt-crm')).'</a>' : '—') . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="8">' . esc_html__('Chưa có bản ghi.', 'tmt-crm') . '</td></tr>';
        }
        echo '</tbody></table>';
        echo '</div>';
    }

    public static function handle_add(): void
    {
        if (!current_user_can('crm_edit')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));
        check_admin_referer('tmt_crm_add_interaction','tmt_crm_nonce');
        $fields = [
            'customer_id' => absint($_POST['customer_id']),
            'type'        => sanitize_key($_POST['type']),
            'content'     => wp_kses_post($_POST['content']),
            'by_user_id'  => get_current_user_id(),
            'due_at'      => !empty($_POST['due_at']) ? sanitize_text_field($_POST['due_at']) : null,
            'done_at'     => null,
        ];
        global $wpdb; $repo = new Interaction_Repository($wpdb);
        $repo->create($fields);
        wp_safe_redirect(admin_url('admin.php?page=tmt-crm-interactions&customer_id='.$fields['customer_id'].'&added=1'));
        exit;
    }

    public static function handle_toggle_done(): void
    {
        if (!current_user_can('crm_edit')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));
        check_admin_referer('tmt_crm_toggle_task_done');
        $id = absint($_GET['id'] ?? 0);
        $done = !empty($_GET['done']);
        global $wpdb; $repo = new Interaction_Repository($wpdb);
        if ($id) $repo->toggle_done($id, $done);
        wp_safe_redirect(wp_get_referer() ?: admin_url('admin.php?page=tmt-crm-interactions'));
        exit;
    }
}