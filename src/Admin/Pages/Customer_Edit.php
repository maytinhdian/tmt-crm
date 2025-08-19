<?php

namespace TMT\CRM\Admin\Pages;

use TMT\CRM\Domain\Repositories\Customer_Repository;
use TMT\CRM\Domain\DTOs\CustomerDTO;

class Customer_Edit
{
    const NONCE_ACTION = 'tmt_crm_save_customer';
    const NONCE_NAME   = 'tmt_crm_nonce';

    public static function render(): void
    {
        if (!current_user_can('crm_edit')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));

        global $wpdb;
        $repo = new Customer_Repository($wpdb);
        $id = isset($_GET['id']) ? absint($_GET['id']) : 0;
        $data = [
            'id'            => $id,
            'type'          => 'individual',
            'company_id'    => null,
            'full_name'     => '',
            'email'         => '',
            'phone'         => '',
            'source'        => '',
            'owner_user_id' => get_current_user_id(),
            'wp_user_id'    => null,
            'notes'         => '',

            'company_name'               => '',
            'company_tax_code'           => '',
            'company_registered_address' => '',
            'acc_contact_name'           => '',
            'acc_contact_email'          => '',
            'acc_contact_phone'          => '',
            'invoice_method'             => 'pdf_etax',
            'vat_rate_default'           => '10',
            'invoice_note'               => '',
            'payment_term'               => 'Prepaid',
            'credit_limit'               => 0,
            'bank_name'                  => '',
            'bank_branch'                => '',
            'bank_account_no'            => '',
            'bank_account_holder'        => '',
            'industry'                   => '',
            'website'                    => '',
        ];
        if ($id) {
            $found = $repo->find($id);
            if ($found) $data = array_merge($data, $found);
        }

        $title = $id ? __('Sửa khách hàng', 'tmt-crm') : __('Thêm khách hàng', 'tmt-crm');
        echo '<div class="wrap">';
        echo '<h1 class="wp-heading-inline">' . esc_html($title) . '</h1>';
        echo ' <a href="' . esc_url(admin_url('admin.php?page=tmt-crm')) . '" class="page-title-action">' . esc_html__('Quay lại danh sách', 'tmt-crm') . '</a>';
        echo '<hr class="wp-header-end" />';

        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" class="tmt-crm-form">';
        echo '<input type="hidden" name="action" value="tmt_crm_save_customer" />';
        echo '<input type="hidden" name="id" value="' . (int)$data['id'] . '" />';
        wp_nonce_field(self::NONCE_ACTION, self::NONCE_NAME);

        echo '<div class="card"><h2>' . esc_html__('Thông tin cơ bản', 'tmt-crm') . '</h2>';
        echo '<table class="form-table" role="presentation"><tbody>';

        echo '<tr><th><label>' . esc_html__('Loại khách', 'tmt-crm') . '</label></th><td><select name="type">';
        foreach (['individual' => __('Khách lẻ', 'tmt-crm'), 'company' => __('Khách công ty', 'tmt-crm')] as $val => $label) {
            printf('<option value="%s" %s>%s</option>', esc_attr($val), selected($data['type'], $val, false), esc_html($label));
        }
        echo '</select></td></tr>';

        echo '<tr><th><label for="company_id">' . esc_html__('Công ty (ID)', 'tmt-crm') . '</label></th><td>';
        printf('<input type="number" class="regular-text" name="company_id" id="company_id" value="%s" placeholder="%s" />', esc_attr((string)($data['company_id'] ?? '')), esc_attr__('ID công ty', 'tmt-crm'));
        echo '</td></tr>';
        // Đoạn thêm vào 

        // BLOCK: Thông tin công ty (ẩn/hiện theo type)
        $is_company = ($data['type'] === 'company');
        $title_info = ($data['type'] === 'company') ? __('Thông tin công ty', 'tmt-crm') : __('Thông tin khách hàng', 'tmt-crm');
        echo '<tr><th colspan="2" style="padding-top:12px;"><h2 id="customer-info-heading" style="margin:0;">' . esc_html($title_info) . '</h2></th></tr>';


        echo '<tr><td colspan="2" style="padding:0">';
        echo '<div id="company-block" class="' . ($is_company ? '' : 'hidden') . '">';

        echo '<table class="form-table" role="presentation"><tbody>';

        echo '<tr><th><label for="company_name">' . esc_html__('Tên công ty', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="company_name" id="company_name" value="%s" />', esc_attr((string)$data['company_name']));
        echo '</td></tr>';

        echo '<tr><th><label for="company_tax_code">' . esc_html__('Mã số thuế', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="company_tax_code" id="company_tax_code" value="%s" />', esc_attr((string)$data['company_tax_code']));
        echo '</td></tr>';

        echo '<tr><th><label for="company_registered_address">' . esc_html__('Địa chỉ pháp lý', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="company_registered_address" id="company_registered_address" value="%s" />', esc_attr((string)$data['company_registered_address']));
        echo '</td></tr>';

        echo '<tr><th colspan="2"><h3>' . esc_html__('Liên hệ & Kế toán', 'tmt-crm') . '</h3></th></tr>';

        echo '<tr><th><label for="acc_contact_name">' . esc_html__('Người phụ trách kế toán', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="acc_contact_name" id="acc_contact_name" value="%s" />', esc_attr((string)$data['acc_contact_name']));
        echo '</td></tr>';

        echo '<tr><th><label for="acc_contact_email">' . esc_html__('Email kế toán', 'tmt-crm') . '</label></th><td>';
        printf('<input type="email" class="regular-text" name="acc_contact_email" id="acc_contact_email" value="%s" />', esc_attr((string)$data['acc_contact_email']));
        echo '</td></tr>';

        echo '<tr><th><label for="acc_contact_phone">' . esc_html__('SĐT kế toán', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="acc_contact_phone" id="acc_contact_phone" value="%s" />', esc_attr((string)$data['acc_contact_phone']));
        echo '</td></tr>';

        echo '<tr><th colspan="2"><h3>' . esc_html__('Hóa đơn & Thuế', 'tmt-crm') . '</h3></th></tr>';

        echo '<tr><th><label for="invoice_method">' . esc_html__('Cách xuất HĐ', 'tmt-crm') . '</label></th><td>';
        echo '<select name="invoice_method" id="invoice_method">';
        foreach (['pdf_etax' => 'Hóa đơn điện tử (PDF)', 'giay' => 'Hóa đơn giấy'] as $v => $label) {
            printf('<option value="%s" %s>%s</option>', esc_attr($v), selected($data['invoice_method'], $v, false), esc_html($label));
        }
        echo '</select></td></tr>';

        echo '<tr><th><label for="vat_rate_default">' . esc_html__('Thuế suất mặc định', 'tmt-crm') . '</label></th><td>';
        echo '<select name="vat_rate_default" id="vat_rate_default">';
        foreach (['10', '8', '5', '0'] as $r) printf('<option value="%s" %s>%s%%</option>', esc_attr($r), selected((string)$data['vat_rate_default'], $r, false), esc_html($r));
        echo '</select></td></tr>';

        echo '<tr><th colspan="2"><h3>' . esc_html__('Thanh toán & Công nợ', 'tmt-crm') . '</h3></th></tr>';

        echo '<tr><th><label for="payment_term">' . esc_html__('Điều khoản thanh toán', 'tmt-crm') . '</label></th><td>';
        echo '<select name="payment_term" id="payment_term">';
        foreach (['Prepaid', 'Net7', 'Net15', 'Net30'] as $t) printf('<option value="%s" %s>%s</option>', esc_attr($t), selected($data['payment_term'], $t, false), esc_html($t));
        echo '</select></td></tr>';

        echo '<tr><th><label for="credit_limit">' . esc_html__('Hạn mức tín dụng', 'tmt-crm') . '</label></th><td>';
        printf('<input type="number" min="0" step="100000" name="credit_limit" id="credit_limit" value="%s" />', esc_attr((string)$data['credit_limit']));
        echo '</td></tr>';

        echo '<tr><th colspan="2"><h3>' . esc_html__('Ngân hàng', 'tmt-crm') . '</h3></th></tr>';

        echo '<tr><th><label>' . esc_html__('Thông tin', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" name="bank_name" placeholder="%s" value="%s" /> ', esc_attr__('Ngân hàng', 'tmt-crm'), esc_attr((string)$data['bank_name']));
        printf('<input type="text" name="bank_branch" placeholder="%s" value="%s" /> ', esc_attr__('Chi nhánh', 'tmt-crm'), esc_attr((string)$data['bank_branch']));
        printf('<input type="text" name="bank_account_no" placeholder="%s" value="%s" /> ', esc_attr__('Số TK', 'tmt-crm'), esc_attr((string)$data['bank_account_no']));
        printf('<input type="text" name="bank_account_holder" placeholder="%s" value="%s" />', esc_attr__('Chủ TK', 'tmt-crm'), esc_attr((string)$data['bank_account_holder']));
        echo '</td></tr>';

        echo '<tr><th colspan="2"><h3>' . esc_html__('Khác', 'tmt-crm') . '</h3></th></tr>';

        echo '<tr><th><label for="industry">' . esc_html__('Ngành nghề', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="industry" id="industry" value="%s" />', esc_attr((string)$data['industry']));
        echo '</td></tr>';

        echo '<tr><th><label for="website">Website</label></th><td>';
        printf('<input type="url" class="regular-text" name="website" id="website" value="%s" />', esc_attr((string)$data['website']));
        echo '</td></tr>';

        echo '<tr><th><label for="invoice_note">' . esc_html__('Ghi chú hóa đơn', 'tmt-crm') . '</label></th><td>';
        printf('<textarea name="invoice_note" id="invoice_note" rows="4" class="large-text">%s</textarea>', esc_textarea((string)$data['invoice_note']));
        echo '</td></tr>';

        echo '</tbody></table>';
        echo '</div>'; // #company-block
        echo '</td></tr>';


        //Kết thúc 

        echo '<tr><th><label for="full_name">' . esc_html__('Họ tên', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="full_name" id="full_name" value="%s" required />', esc_attr((string)$data['full_name']));
        echo '</td></tr>';

        echo '<tr><th><label for="email">Email</label></th><td>';
        printf('<input type="email" class="regular-text" name="email" id="email" value="%s" />', esc_attr((string)$data['email']));
        echo '</td></tr>';

        echo '<tr><th><label for="phone">' . esc_html__('SĐT', 'tmt-crm') . '</label></th><td>';
        printf('<input type="text" class="regular-text" name="phone" id="phone" value="%s" />', esc_attr((string)$data['phone']));
        echo '</td></tr>';

        echo '<tr><th><label for="source">' . esc_html__('Nguồn', 'tmt-crm') . '</label></th><td>';
        $sources = ['', 'Facebook', 'Zalo', 'Website', 'Referral', 'Khác'];
        echo '<select name="source" id="source">';
        foreach ($sources as $s) printf('<option value="%s" %s>%s</option>', esc_attr($s), selected($data['source'], $s, false), esc_html($s ?: '—'));
        echo '</select></td></tr>';

        echo '<tr><th><label for="owner_user_id">' . esc_html__('Nhân viên phụ trách', 'tmt-crm') . '</label></th><td>';
        wp_dropdown_users([
            'name'     => 'owner_user_id',
            'selected' => (int)$data['owner_user_id'],
            'show'     => 'display_name',
            'class'    => 'regular-text',
        ]);
        echo '</td></tr>';

        echo '<tr><th><label for="notes">' . esc_html__('Ghi chú', 'tmt-crm') . '</label></th><td>';
        printf('<textarea name="notes" id="notes" rows="5" class="large-text">%s</textarea>', esc_textarea((string)$data['notes']));
        echo '</td></tr>';

        echo '</tbody></table></div>';
        submit_button($id ? __('Cập nhật', 'tmt-crm') : __('Tạo khách hàng', 'tmt-crm'));
        echo '</form></div>';
?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const typeSel = document.querySelector('select[name="type"]');
                const block = document.getElementById('company-block');
                const heading = document.getElementById('customer-info-heading');
                const reqIds = ['company_name', 'company_tax_code', 'company_registered_address', 'acc_contact_email'];

                function sync() {
                    const isCompany = typeSel.value === 'company';

                    // đổi tiêu đề
                    if (heading) {
                        heading.textContent = isCompany ? 'Thông tin công ty' : 'Thông tin khách hàng';
                    }

                    // ẩn/hiện block field công ty
                    block.classList.toggle('hidden', !isCompany);

                    // required các field công ty
                    reqIds.forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.required = isCompany;
                    });
                }

                typeSel.addEventListener('change', sync);
                sync();
            });
        </script>
        <style>
            .hidden {
                display: none
            }
        </style>
<?php

    }

    public static function handle_save(): void
    {
        if (!current_user_can('crm_edit')) wp_die(__('Bạn không có quyền.', 'tmt-crm'));
        check_admin_referer(self::NONCE_ACTION, self::NONCE_NAME);

        $id = absint($_POST['id'] ?? 0);
        $fields = [
            'type'          => (($_POST['type'] ?? '') === 'company') ? 'company' : 'individual',
            'company_id'    => isset($_POST['company_id']) ? (absint($_POST['company_id']) ?: null) : null,
            'full_name'     => sanitize_text_field($_POST['full_name'] ?? ''),
            'email'         => sanitize_email($_POST['email'] ?? ''),
            'phone'         => sanitize_text_field($_POST['phone'] ?? ''),
            'source'        => sanitize_text_field($_POST['source'] ?? ''),
            'owner_user_id' => absint($_POST['owner_user_id'] ?? 0) ?: get_current_user_id(),
            'notes'         => wp_kses_post($_POST['notes'] ?? ''),
        ];

        // nếu là khách công ty -> nhận thêm field
        if ($fields['type'] === 'company') {
            $fields += [
                'company_name'               => sanitize_text_field($_POST['company_name'] ?? ''),
                'company_tax_code'           => preg_replace('/[^0-9]/', '', $_POST['company_tax_code'] ?? ''),
                'company_registered_address' => sanitize_text_field($_POST['company_registered_address'] ?? ''),
                'acc_contact_name'           => sanitize_text_field($_POST['acc_contact_name'] ?? ''),
                'acc_contact_email'          => sanitize_email($_POST['acc_contact_email'] ?? ''),
                'acc_contact_phone'          => sanitize_text_field($_POST['acc_contact_phone'] ?? ''),
                'invoice_method'             => in_array(($_POST['invoice_method'] ?? 'pdf_etax'), ['pdf_etax', 'giay'], true) ? $_POST['invoice_method'] : 'pdf_etax',
                'vat_rate_default'           => in_array(($_POST['vat_rate_default'] ?? '10'), ['0', '5', '8', '10'], true) ? $_POST['vat_rate_default'] : '10',
                'invoice_note'               => sanitize_textarea_field($_POST['invoice_note'] ?? ''),
                'payment_term'               => in_array(($_POST['payment_term'] ?? 'Prepaid'), ['Prepaid', 'Net7', 'Net15', 'Net30'], true) ? $_POST['payment_term'] : 'Prepaid',
                'credit_limit'               => absint($_POST['credit_limit'] ?? 0),
                'bank_name'                  => sanitize_text_field($_POST['bank_name'] ?? ''),
                'bank_branch'                => sanitize_text_field($_POST['bank_branch'] ?? ''),
                'bank_account_no'            => sanitize_text_field($_POST['bank_account_no'] ?? ''),
                'bank_account_holder'        => sanitize_text_field($_POST['bank_account_holder'] ?? ''),
                'industry'                   => sanitize_text_field($_POST['industry'] ?? ''),
                'website'                    => esc_url_raw($_POST['website'] ?? ''),
            ];

            // validate bắt buộc
            foreach (['company_name', 'company_tax_code', 'company_registered_address', 'acc_contact_email'] as $k) {
                if (empty($fields[$k])) wp_die('Thiếu thông tin bắt buộc: ' . esc_html($k));
            }
        }

        global $wpdb;
        $repo = new Customer_Repository($wpdb);
        if ($id) {
            $repo->update($id, $fields);
        } else {
            $dto = new CustomerDTO(
                id: null,
                type: $fields['type'],
                company_id: $fields['company_id'],
                full_name: $fields['full_name'],
                email: $fields['email'],
                phone: $fields['phone'],
                source: $fields['source'],
                owner_user_id: $fields['owner_user_id'],
                wp_user_id: null,
                notes: $fields['notes'],
            );
            $id = $repo->create($dto);
        }
        wp_safe_redirect(admin_url('admin.php?page=tmt-crm&action=edit&id=' . (int)$id . '&updated=1'));
        exit;
    }
}
