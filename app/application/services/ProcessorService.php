<?php

namespace app\application\services;

use app\domain\LoanRequest\repositories\ReadRequestRepositoryInterface;
use app\domain\LoanRequest\repositories\WriteRequestRepositoryInterface;

class ProcessorService implements ProcessorServiceInterface
{
    public function __construct(
        private readonly ReadRequestRepositoryInterface $readRepository,
        private readonly WriteRequestRepositoryInterface $writeRepository
    ) {
    }

    public function processRequests(int $delay): int
    {
        $requests = $this->readRepository->findPendingRequests();
        $processed = 0;

        foreach ($requests as $request) {
            sleep($delay);

            $hasApproved = $this->readRepository->hasApprovedRequest($request->getUserId());
            
            if ($hasApproved) {
                $request->decline();
            } else {
                $approved = (random_int(1, 100) <= 10);
                if ($approved) {
                    if (!$this->readRepository->hasApprovedRequest($request->getUserId())) {
                        $request->approve();
                    } else {
                        $request->decline();
                    }
                } else {
                    $request->decline();
                }
            }

            $this->writeRepository->update($request);
            $processed++;
        }

        return $processed;
    }
}

