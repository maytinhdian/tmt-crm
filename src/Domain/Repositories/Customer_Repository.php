<?php

namespace TMT\CRM\Domain\Repositories;

use wpdb;
use TMT\CRM\Domain\DTOs\CustomerDTO;

class Customer_Repository
{
    public function __construct(private wpdb $db) {}
    private function table(): string
    {
        return $this->db->prefix . 'crm_customers';
    }

    public function create(CustomerDTO $data): int
    {
        $this->db->insert($this->table(), [
            // --- các field đang có ---
            'type'          => $data->type,
            'company_id'    => $data->company_id,   // nếu là khách công ty -> liên kết record công ty
            'full_name'     => $data->full_name,
            'email'         => $data->email,
            'phone'         => $data->phone,
            'source'        => $data->source,
            'owner_user_id' => $data->owner_user_id,
            'wp_user_id'    => $data->wp_user_id,
            'notes'         => $data->notes,

            // --- các field mở rộng cho khách công ty (đặt nullable, chỉ ghi khi type = company) ---
            'company_name'               => $data->company_name,
            'company_tax_code'           => $data->company_tax_code,
            'company_registered_address' => $data->company_registered_address,

            'acc_contact_name'           => $data->acc_contact_name,
            'acc_contact_email'          => $data->acc_contact_email,
            'acc_contact_phone'          => $data->acc_contact_phone,

            'invoice_method'             => $data->invoice_method,      // pdf_etax | giay
            'vat_rate_default'           => $data->vat_rate_default,    // 0|5|8|10
            'invoice_note'               => $data->invoice_note,

            'payment_term'               => $data->payment_term,        // Prepaid|Net7|Net15|Net30
            'credit_limit'               => $data->credit_limit,

            'bank_name'                  => $data->bank_name,
            'bank_branch'                => $data->bank_branch,
            'bank_account_no'            => $data->bank_account_no,
            'bank_account_holder'        => $data->bank_account_holder,

            'industry'                   => $data->industry,
            'website'                    => $data->website,

            // timestamps
            'created_at'    => current_time('mysql'),
            'updated_at'    => current_time('mysql'),
        ], [
            // formats: khớp số lượng phần tử trên
            '%s',
            '%d',
            '%s',
            '%s',
            '%s',
            '%s',
            '%d',
            '%d',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%d',
            '%s',
            '%s',
            '%d',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s'
        ]);

        return (int)$this->db->insert_id;
    }

    public function update(int $id, array $fields): bool
    {
        if (!$id) return false;

        // Whitelist TẤT CẢ các cột có thể cập nhật
        $fields = array_intersect_key($fields, array_flip([
            'type',
            'company_id',
            'full_name',
            'email',
            'phone',
            'source',
            'owner_user_id',
            'wp_user_id',
            'notes',
            'company_name',
            'company_tax_code',
            'company_registered_address',
            'acc_contact_name',
            'acc_contact_email',
            'acc_contact_phone',
            'invoice_method',
            'vat_rate_default',
            'invoice_note',
            'payment_term',
            'credit_limit',
            'bank_name',
            'bank_branch',
            'bank_account_no',
            'bank_account_holder',
            'industry',
            'website'
        ]));

        if (!$fields) return false;

        $fields['updated_at'] = current_time('mysql');
        return (bool)$this->db->update($this->table(), $fields, ['id' => $id]);
    }

    public function find(int $id): ?array
    {
        $sql = $this->db->prepare("SELECT * FROM {$this->table()} WHERE id=%d", $id);
        $row = $this->db->get_row($sql, ARRAY_A);
        return $row ?: null;
    }

    public function search(array $filters = [], int $page = 1, int $per_page = 20): array
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['q'])) {
            $like = '%' . $this->db->esc_like($filters['q']) . '%';
            $where[] = '(full_name LIKE %s OR email LIKE %s OR phone LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if (!empty($filters['type'])) {
            $where[] = 'type=%s';
            $params[] = $filters['type'];
        }
        if (!empty($filters['owner_user_id'])) {
            $where[] = 'owner_user_id=%d';
            $params[] = (int)$filters['owner_user_id'];
        }
        if (!empty($filters['company_id'])) {
            $where[] = 'company_id=%d';
            $params[] = (int)$filters['company_id'];
        }
        $where_sql = 'WHERE ' . implode(' AND ', $where);
        $limit = max(1, (int)$per_page);
        $offset = max(0, ($page - 1) * $limit);
        $sql = "SELECT SQL_CALC_FOUND_ROWS * FROM {$this->table()} $where_sql ORDER BY updated_at DESC LIMIT $limit OFFSET $offset";
        $prepared = $this->db->prepare($sql, $params);
        $items = $this->db->get_results($prepared, ARRAY_A);
        $total = (int)$this->db->get_var('SELECT FOUND_ROWS()');
        return ['items' => $items ?: [], 'total' => $total, 'page' => $page, 'per_page' => $per_page];
    }
}
