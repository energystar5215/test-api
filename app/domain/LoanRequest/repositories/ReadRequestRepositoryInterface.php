<?php

namespace app\domain\LoanRequest\repositories;

use app\domain\LoanRequest\entities\LoanRequest;

interface ReadRequestRepositoryInterface
{
    public function findById(int $id): ?LoanRequest;
    public function hasApprovedRequest(int $userId): bool;
    public function findPendingRequests(): array;
}

