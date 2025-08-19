<?php

namespace TMT\CRM\Admin\Pages;

use TMT\CRM\Domain\Repositories\Customer_Repository;

class Customers
{
    // public static function render(): void
    // {
    //     if (!current_user_can('crm_read')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));

    //     $action = $_GET['action'] ?? '';
    //     if (in_array($action, ['new', 'edit'], true)) {
    //         Customer_Edit::render();
    //         return;
    //     }

    //     global $wpdb;
    //     $repo = new Customer_Repository($wpdb);
    //     $q    = sanitize_text_field($_GET['s'] ?? '');
    //     $page = max(1, absint($_GET['paged'] ?? 1));
    //     $per_page = 20;
    //     $result = $repo->search(['q' => $q], $page, $per_page);

    //     echo '<div class="wrap">';
    //     echo '<h1 class="wp-heading-inline">' . esc_html__('Khách hàng', 'tmt-crm') . '</h1>';
    //     echo ' <a href="' . esc_url(admin_url('admin.php?page=tmt-crm&action=new')) . '" class="page-title-action">' . esc_html__('Thêm mới', 'tmt-crm') . '</a>';
    //     echo '<hr class="wp-header-end" />';

    //     echo '<form method="get"><input type="hidden" name="page" value="tmt-crm" />';
    //     echo '<p class="search-box">';
    //     echo '<label class="screen-reader-text">Tìm khách:</label>';
    //     echo '<input type="search" name="s" value="' . esc_attr($q) . '" />';
    //     submit_button(__('Tìm kiếm', 'tmt-crm'), 'button', false, false, ['id' => 'search-submit']);
    //     echo '</p></form>';

    //     echo '<table class="wp-list-table widefat fixed striped">';
    //     echo '<thead><tr>';
    //     echo '<th>' . esc_html__('Tên', 'tmt-crm') . '</th>';
    //     echo '<th>Email</th><th>' . esc_html__('SĐT', 'tmt-crm') . '</th>';
    //     echo '<th>' . esc_html__('Loại', 'tmt-crm') . '</th>';
    //     echo '<th>' . esc_html__('Phụ trách', 'tmt-crm') . '</th>';
    //     echo '<th>' . esc_html__('Cập nhật', 'tmt-crm') . '</th>';
    //     echo '</tr></thead><tbody>';

    //     if (empty($result['items'])) {
    //         echo '<tr><td colspan="6">' . esc_html__('Không có khách hàng.', 'tmt-crm') . '</td></tr>';
    //     } else {
    //         foreach ($result['items'] as $row) {
    //             $edit_url = admin_url('admin.php?page=tmt-crm&action=edit&id=' . (int)$row['id']);
    //             echo '<tr>';
    //             echo '<td><strong><a href="' . esc_url($edit_url) . '">' . esc_html($row['full_name']) . '</a></strong></td>';
    //             echo '<td>' . esc_html($row['email']) . '</td>';
    //             echo '<td>' . esc_html($row['phone']) . '</td>';
    //             echo '<td>' . esc_html($row['type']) . '</td>';
    //             $owner = $row['owner_user_id'] ? get_user_by('id', $row['owner_user_id']) : null;
    //             echo '<td>' . ($owner ? esc_html($owner->display_name) : '-') . '</td>';
    //             echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $row['updated_at'])) . '</td>';
    //             echo '</tr>';
    //         }
    //     }
    //     echo '</tbody></table>';

    //     $total_pages = ceil(max(1, (int)$result['total']) / $per_page);
    //     if ($total_pages > 1) {
    //         echo '<div class="tablenav"><div class="tablenav-pages">';
    //         echo paginate_links([
    //             'base' => add_query_arg('paged', '%#%'),
    //             'format' => '',
    //             'prev_text' => __('« Trước'),
    //             'next_text' => __('Sau »'),
    //             'total' => $total_pages,
    //             'current' => $page
    //         ]);
    //         echo '</div></div>';
    //     }
    //     echo '</div>';
    // }
    public static function render(): void
    {
        if (!current_user_can('crm_read')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));

        // $action = $_GET['action'] ?? '';
        // if (in_array($action, ['new', 'edit'], true)) {
        //     Customer_Edit::render();
        //     return;
        // }


        $action = $_GET['action'] ?? '';
        if (in_array($action, ['new', 'edit', 'view'], true)) {
            if ($action === 'view') {
                Customer_View::render();
            } else {
                Customer_Edit::render();
            }
            return;
        }

        global $wpdb;
        $repo = new Customer_Repository($wpdb);

        // --- Filters ---
        $q      = sanitize_text_field($_GET['s'] ?? '');
        $type   = in_array(($_GET['type'] ?? ''), ['individual', 'company'], true) ? $_GET['type'] : '';
        $owner  = absint($_GET['owner_user_id'] ?? 0) ?: null;

        $page     = max(1, absint($_GET['paged'] ?? 1));
        $per_page = 20;

        $filters = ['q' => $q];
        if ($type)  $filters['type'] = $type;
        if ($owner) $filters['owner_user_id'] = $owner;

        $result = $repo->search($filters, $page, $per_page);
        $items  = $result['items'];
        $total  = (int)($result['total'] ?? 0);

        echo '<div class="wrap">';
        echo '<h1 class="wp-heading-inline">' . esc_html__('Khách hàng', 'tmt-crm') . '</h1>';
        echo ' <a href="' . esc_url(admin_url('admin.php?page=tmt-crm&action=new')) . '" class="page-title-action">' . esc_html__('Thêm mới', 'tmt-crm') . '</a>';
        echo '<hr class="wp-header-end" />';

        // --- Search + Filters form ---
        echo '<form method="get" style="margin:12px 0 16px 0;">';
        echo '<input type="hidden" name="page" value="tmt-crm" />';

        echo '<input type="search" name="s" value="' . esc_attr($q) . '" placeholder="' . esc_attr__('Tìm tên/email/điện thoại…', 'tmt-crm') . '" /> ';

        echo '<select name="type" style="min-width:180px;">';
        echo '<option value="">' . esc_html__('— Tất cả loại —', 'tmt-crm') . '</option>';
        echo '<option value="individual" ' . selected($type, 'individual', false) . '>' . esc_html__('Khách lẻ', 'tmt-crm') . '</option>';
        echo '<option value="company" ' . selected($type, 'company', false) . '>' . esc_html__('Khách công ty', 'tmt-crm') . '</option>';
        echo '</select> ';

        // filter theo nhân viên (tuỳ chọn)
        wp_dropdown_users([
            'name'             => 'owner_user_id',
            'selected'         => (int)($owner ?? 0),
            'show'             => 'display_name',
            'include_selected' => true,
            'show_option_all'  => __('— Tất cả NV —', 'tmt-crm'),
        ]);

        submit_button(__('Lọc', 'tmt-crm'), 'secondary', '', false, ['style' => 'margin-left:6px;']);
        echo '</form>';

        // --- Table ---
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr>';
        echo '<th style="width:70px">ID</th>';
        echo '<th>' . esc_html__('Tên', 'tmt-crm') . '</th>';
        echo '<th>Email</th>';
        echo '<th>' . esc_html__('SĐT', 'tmt-crm') . '</th>';
        echo '<th style="width:120px">' . esc_html__('Loại', 'tmt-crm') . '</th>';
        echo '<th>' . esc_html__('Công ty', 'tmt-crm') . '</th>';
        echo '<th style="width:160px">' . esc_html__('Phụ trách', 'tmt-crm') . '</th>';
        echo '<th style="width:140px">' . esc_html__('Cập nhật', 'tmt-crm') . '</th>';
        echo '</tr></thead><tbody>';

        if (empty($items)) {
            echo '<tr><td colspan="8">' . esc_html__('Không có khách hàng.', 'tmt-crm') . '</td></tr>';
        } else {
            foreach ($items as $row) {
                // $edit_url = admin_url('admin.php?page=tmt-crm&action=edit&id=' . (int)$row['id']);

                $view_url = admin_url('admin.php?page=tmt-crm&action=view&id=' . (int)$row['id']);
                $edit_url = admin_url('admin.php?page=tmt-crm&action=edit&id=' . (int)$row['id']);
                echo '<td><strong><a href="' . esc_url($view_url) . '">' . esc_html($row['full_name'] ?: '—') . '</a></strong>'
                    . '<div class="row-actions"><span class="edit"><a href="' . esc_url($edit_url) . '">' . esc_html__('Sửa', 'tmt-crm') . '</a></span></div>'
                    . '</td>';

                $type_label = ($row['type'] === 'company') ? __('Khách công ty', 'tmt-crm') : __('Khách lẻ', 'tmt-crm');

                // Cột công ty: ưu tiên tên công ty (nếu bạn lưu trong bảng customers), fallback company_id
                $company_col = '';
                if (($row['type'] ?? '') === 'company') {
                    if (!empty($row['company_name'])) {
                        $company_col = esc_html($row['company_name']);
                        if (!empty($row['company_tax_code'])) $company_col .= ' — ' . esc_html__('MST:', 'tmt-crm') . ' ' . esc_html($row['company_tax_code']);
                    } elseif (!empty($row['company_id'])) {
                        $company_col = 'ID: ' . (int)$row['company_id'];
                    } else {
                        $company_col = '—';
                    }
                } else {
                    $company_col = '—';
                }

                $owner_user_id = (int)($row['owner_user_id'] ?? 0);
                $owner = $owner_user_id ? get_user_by('id', $owner_user_id) : null;

                echo '<tr>';
                echo '<td>#' . (int)$row['id'] . '</td>';
                echo '<td><strong><a href="' . esc_url($edit_url) . '">' . esc_html($row['full_name'] ?: '—') . '</a></strong></td>';
                echo '<td>' . esc_html($row['email'] ?: '') . '</td>';
                echo '<td>' . esc_html($row['phone'] ?: '') . '</td>';
                echo '<td>' . esc_html($type_label) . '</td>';
                echo '<td>' . $company_col . '</td>';
                echo '<td>' . ($owner ? esc_html($owner->display_name) : '—') . '</td>';
                echo '<td>' . esc_html(mysql2date('Y-m-d H:i', $row['updated_at'])) . '</td>';
                echo '</tr>';
            }
        }
        echo '</tbody></table>';

        // --- Pagination ---
        $total_pages = max(1, (int)ceil($total / $per_page));
        if ($total_pages > 1) {
            // giữ lại các query hiện tại
            $base = remove_query_arg('paged');
            $base = add_query_arg(['paged' => '%#%'], $base);
            echo '<div class="tablenav"><div class="tablenav-pages">';
            echo paginate_links([
                'base'      => $base,
                'total'     => $total_pages,
                'current'   => $page,
                'prev_text' => __('« Trước', 'tmt-crm'),
                'next_text' => __('Sau »', 'tmt-crm'),
            ]);
            echo '</div></div>';
        }

        echo '</div>';
    }
}
