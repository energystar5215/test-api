<?php

namespace app\infrastructure\repositories;

use app\domain\LoanRequest\entities\LoanRequest;
use app\domain\LoanRequest\repositories\ReadRequestRepositoryInterface;
use app\domain\LoanRequest\repositories\WriteRequestRepositoryInterface;
use Yii;
use yii\db\Connection;

class WriteRequestRepository implements WriteRequestRepositoryInterface
{
    public function __construct(
        private readonly Connection $db,
        private readonly ReadRequestRepositoryInterface $readRepository
    ) {
    }

    public function save(LoanRequest $request): LoanRequest
    {
    
        $sql = 'INSERT INTO requests (user_id, amount, term, status, created_at, updated_at) 
                VALUES (:user_id, :amount, :term, :status, :created_at, :updated_at) 
                RETURNING id';
        
        $id = (int)$this->db->createCommand($sql)
            ->bindValue(':user_id', $request->getUserId())
            ->bindValue(':amount', $request->getAmount())
            ->bindValue(':term', $request->getTerm())
            ->bindValue(':status', $request->getStatus()->value)
            ->bindValue(':created_at', $request->getCreatedAt()->format('Y-m-d H:i:s'))
            ->bindValue(':updated_at', $request->getUpdatedAt()->format('Y-m-d H:i:s'))
            ->queryScalar();

        return $this->readRepository->findById($id) 
            ?? throw new \RuntimeException('Failed to retrieve saved request');
    }

    public function update(LoanRequest $request): LoanRequest
    {
        if ($request->getId() === null) {
            throw new \RuntimeException('Cannot update request without ID');
        }

        $transaction = $this->db->beginTransaction();
        try {
            $this->db->createCommand()
                ->setSql('SELECT * FROM requests WHERE id = :id FOR UPDATE')
                ->bindValue(':id', $request->getId())
                ->execute();

            $this->db->createCommand()
                ->update('requests', [
                    'status' => $request->getStatus()->value,
                    'updated_at' => $request->getUpdatedAt()->format('Y-m-d H:i:s'),
                ], ['id' => $request->getId()])
                ->execute();

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }

        return $this->readRepository->findById($request->getId())
            ?? throw new \RuntimeException('Failed to retrieve updated request');
    }
}

