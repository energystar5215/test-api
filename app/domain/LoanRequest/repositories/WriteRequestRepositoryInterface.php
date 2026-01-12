<?php

namespace app\domain\LoanRequest\repositories;

use app\domain\LoanRequest\entities\LoanRequest;

interface WriteRequestRepositoryInterface
{
    public function save(LoanRequest $request): LoanRequest;
    public function update(LoanRequest $request): LoanRequest;
}

