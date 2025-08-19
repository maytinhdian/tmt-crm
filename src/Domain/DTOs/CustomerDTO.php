<?php

namespace TMT\CRM\Domain\DTOs;


class CustomerDTO
{
    public function __construct(
        public ?int $id,
        public string $type,
        public ?int $company_id,
        public string $full_name,
        public ?string $email,
        public ?string $phone,
        public ?string $source,
        public ?int $owner_user_id,
        public ?int $wp_user_id,
        public ?string $notes,
    ) {}
    // ... các field sẵn có
    public string $customer_type = 'retail';

    // Company
    public ?string $company_name = null;
    public ?string $company_tax_code = null;
    public ?string $company_registered_address = null;

    // Contacts (accounting)
    public ?string $acc_contact_name = null;
    public ?string $acc_contact_email = null;
    public ?string $acc_contact_phone = null;

    // Invoice & tax
    public ?string $invoice_method = 'pdf_etax';
    public ?string $vat_rate_default = '10';
    public ?string $invoice_note = null;

    // Payment / credit
    public ?string $payment_term = 'Prepaid';
    public int $credit_limit = 0;

    // Bank
    public ?string $bank_name = null;
    public ?string $bank_branch = null;
    public ?string $bank_account_no = null;
    public ?string $bank_account_holder = null;

    // Other
    public ?string $industry = null;
    public ?string $website = null;

    public static function fromPost(array $src): self
    {
        $s = new self();
        // ... map các field cũ
        $s->customer_type = ($src['customer_type'] ?? 'retail') === 'company' ? 'company' : 'retail';

        if ($s->customer_type === 'company') {
            $s->company_name = sanitize_text_field($src['company_name'] ?? '');
            $s->company_tax_code = preg_replace('/[^0-9]/', '', $src['company_tax_code'] ?? '');
            $s->company_registered_address = sanitize_text_field($src['company_registered_address'] ?? '');

            $s->acc_contact_name  = sanitize_text_field($src['acc_contact_name'] ?? '');
            $s->acc_contact_email = sanitize_email($src['acc_contact_email'] ?? '');
            $s->acc_contact_phone = sanitize_text_field($src['acc_contact_phone'] ?? '');

            $s->invoice_method   = in_array(($src['invoice_method'] ?? 'pdf_etax'), ['pdf_etax', 'giay'], true) ? $src['invoice_method'] : 'pdf_etax';
            $s->vat_rate_default = in_array(($src['vat_rate_default'] ?? '10'), ['0', '5', '8', '10'], true) ? $src['vat_rate_default'] : '10';
            $s->invoice_note     = sanitize_textarea_field($src['invoice_note'] ?? '');

            $s->payment_term = in_array(($src['payment_term'] ?? 'Prepaid'), ['Prepaid', 'Net7', 'Net15', 'Net30'], true) ? $src['payment_term'] : 'Prepaid';
            $s->credit_limit = absint($src['credit_limit'] ?? 0);

            $s->bank_name = sanitize_text_field($src['bank_name'] ?? '');
            $s->bank_branch = sanitize_text_field($src['bank_branch'] ?? '');
            $s->bank_account_no = sanitize_text_field($src['bank_account_no'] ?? '');
            $s->bank_account_holder = sanitize_text_field($src['bank_account_holder'] ?? '');

            $s->industry = sanitize_text_field($src['industry'] ?? '');
            $s->website  = esc_url_raw($src['website'] ?? '');
        }
        return $s;
    }
}
