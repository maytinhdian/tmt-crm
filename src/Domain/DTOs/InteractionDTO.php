<?php
namespace TMT\CRM\Domain\DTOs;

class InteractionDTO
{
    public function __construct(
        public ?int $id,
        public int $customer_id,
        public string $type,
        public ?string $content,
        public int $by_user_id,
        public ?string $due_at,
        public ?string $done_at,
        public ?string $created_at,
    ) {}
}