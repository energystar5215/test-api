<?php

namespace app\infrastructure\dto;

class CreateRequestDto
{
    public int $userId;
    public int $amount;
    public int $term;

    public function __construct(int $userId, int $amount, int $term)
    {
        $this->userId = $userId;
        $this->amount = $amount;
        $this->term = $term;
    }
}

