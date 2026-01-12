<?php

namespace app\application\services;

use app\domain\LoanRequest\entities\LoanRequest;
use app\infrastructure\dto\CreateRequestDto;

interface RequestServiceInterface
{
    public function createRequest(CreateRequestDto $dto): LoanRequest;
}

