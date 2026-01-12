<?php

namespace app\application\services;

use app\domain\LoanRequest\entities\LoanRequest;
use app\domain\LoanRequest\repositories\ReadRequestRepositoryInterface;
use app\domain\LoanRequest\repositories\WriteRequestRepositoryInterface;
use app\infrastructure\dto\CreateRequestDto;

class RequestService implements RequestServiceInterface
{
    public function __construct(
        private readonly ReadRequestRepositoryInterface $readRepository,
        private readonly WriteRequestRepositoryInterface $writeRepository
    ) {
    }

    public function createRequest(CreateRequestDto $dto): LoanRequest
    {
        if ($this->readRepository->hasApprovedRequest($dto->userId)) {
            throw new \RuntimeException('User already has an approved request');
        }

        $request = new LoanRequest(
            $dto->userId,
            $dto->amount,
            $dto->term
        );

        return $this->writeRepository->save($request);
    }
}

