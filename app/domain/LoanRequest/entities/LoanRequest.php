<?php

namespace app\domain\LoanRequest\entities;

use app\domain\LoanRequest\enums\RequestStatus;

class LoanRequest
{
    public function __construct(
        private readonly int $userId,
        private readonly int $amount,
        private readonly int $term,
        private ?int $id = null,
        private RequestStatus $status = RequestStatus::PENDING,
        private readonly \DateTimeImmutable $createdAt = new \DateTimeImmutable(),
        private \DateTimeImmutable $updatedAt = new \DateTimeImmutable()
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getTerm(): int
    {
        return $this->term;
    }

    public function getStatus(): RequestStatus
    {
        return $this->status;
    }

    public function approve(): void
    {
        $this->status = RequestStatus::APPROVED;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function decline(): void
    {
        $this->status = RequestStatus::DECLINED;
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}

