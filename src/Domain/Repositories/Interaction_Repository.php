<?php
namespace TMT\CRM\Domain\Repositories;

use wpdb;

class Interaction_Repository
{
    public function __construct(private wpdb $db) {}
    private function table(): string { return $this->db->prefix . 'crm_interactions'; }

    public function create(array $fields): int
    {
        $this->db->insert($this->table(), [
            'customer_id' => (int)$fields['customer_id'],
            'type'        => $fields['type'],
            'content'     => $fields['content'],
            'by_user_id'  => (int)$fields['by_user_id'],
            'due_at'      => $fields['due_at'],
            'done_at'     => $fields['done_at'],
            'created_at'  => current_time('mysql'),
        ], ['%d','%s','%s','%d','%s','%s','%s']);
        return (int)$this->db->insert_id;
    }

    public function toggle_done(int $id, bool $done): bool
    {
        return (bool)$this->db->update($this->table(), [
            'done_at' => $done ? current_time('mysql') : null,
        ], ['id' => $id], ['%s']);
    }

    public function list(array $filters = [], int $limit = 50): array
    {
        $where = ['1=1']; $params = [];
        if (!empty($filters['customer_id'])) { $where[] = 'customer_id=%d'; $params[] = (int)$filters['customer_id']; }
        if (!empty($filters['type'])) { $where[] = 'type=%s'; $params[] = $filters['type']; }
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'open') { $where[] = 'done_at IS NULL'; }
            if ($filters['status'] === 'done') { $where[] = 'done_at IS NOT NULL'; }
        }
        $where_sql = 'WHERE ' . implode(' AND ', $where);
        $sql = "SELECT * FROM {$this->table()} $where_sql ORDER BY created_at DESC LIMIT %d";
        $params[] = (int)$limit;
        $prepared = $this->db->prepare($sql, $params);
        return $this->db->get_results($prepared, ARRAY_A) ?: [];
    }

    public function due_tasks(): array
    {
        $now = current_time('mysql');
        $sql = $this->db->prepare("SELECT * FROM {$this->table()} WHERE type='task' AND done_at IS NULL AND due_at IS NOT NULL AND due_at <= %s ORDER BY due_at ASC LIMIT 200", $now);
        return $this->db->get_results($sql, ARRAY_A) ?: [];
    }
}