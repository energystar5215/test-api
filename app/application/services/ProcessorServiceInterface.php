<?php

namespace app\application\services;

interface ProcessorServiceInterface
{
    public function processRequests(int $delay): int;
}

