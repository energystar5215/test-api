<?php

namespace app\openapi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Loans API",
    description: "API для подачи и обработки заявок на займ"
)]
#[OA\Server(
    url: "http://localhost",
    description: "Local server"
)]
class OpenApiSpec
{
}

