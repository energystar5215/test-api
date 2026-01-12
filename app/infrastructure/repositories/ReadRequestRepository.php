<?php

namespace app\infrastructure\repositories;

use app\domain\LoanRequest\entities\LoanRequest;
use app\domain\LoanRequest\enums\RequestStatus;
use app\domain\LoanRequest\repositories\ReadRequestRepositoryInterface;
use Yii;
use yii\db\Connection;

class ReadRequestRepository implements ReadRequestRepositoryInterface
{
    public function __construct(
        private readonly Connection $db
    ) {
    }

    public function findById(int $id): ?LoanRequest
    {
        $row = $this->db->createCommand()
            ->select('*')
            ->from('requests')
            ->where(['id' => $id])
            ->queryOne();

        if (!$row) {
            return null;
        }

        return $this->mapToEntity($row);
    }

    public function hasApprovedRequest(int $userId): bool
    {
        $count = $this->db->createCommand()
            ->select('COUNT(*)')
            ->from('requests')
            ->where([
                'user_id' => $userId,
                'status' => RequestStatus::APPROVED->value,
            ])
            ->queryScalar();

        return (int)$count > 0;
    }

    public function findPendingRequests(): array
    {
        $rows = $this->db->createCommand()
            ->select('*')
            ->from('requests')
            ->where(['status' => RequestStatus::PENDING->value])
            ->orderBy(['id' => SORT_ASC])
            ->queryAll();

        return array_map([$this, 'mapToEntity'], $rows);
    }

    private function mapToEntity(array $row): LoanRequest
    {
        return new LoanRequest(
            (int)$row['user_id'],
            (int)$row['amount'],
            (int)$row['term'],
            (int)$row['id'],
            RequestStatus::from($row['status']),
            new \DateTimeImmutable($row['created_at']),
            new \DateTimeImmutable($row['updated_at'])
        );
    }
}

