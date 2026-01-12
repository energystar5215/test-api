<?php

use app\application\services\ProcessorService;
use app\application\services\ProcessorServiceInterface;
use app\application\services\RequestService;
use app\application\services\RequestServiceInterface;
use app\domain\LoanRequest\repositories\ReadRequestRepositoryInterface;
use app\domain\LoanRequest\repositories\WriteRequestRepositoryInterface;
use app\infrastructure\repositories\ReadRequestRepository;
use app\infrastructure\repositories\WriteRequestRepository;
use yii\di\Container;

return [
    ReadRequestRepositoryInterface::class => function (Container $container) {
        return new ReadRequestRepository(
            \Yii::$app->db
        );
    },

    WriteRequestRepositoryInterface::class => function (Container $container) {
        return new WriteRequestRepository(
            \Yii::$app->db,
            $container->get(ReadRequestRepositoryInterface::class)
        );
    },

    RequestServiceInterface::class => function (Container $container) {
        return new RequestService(
            $container->get(ReadRequestRepositoryInterface::class),
            $container->get(WriteRequestRepositoryInterface::class)
        );
    },

    ProcessorServiceInterface::class => function (Container $container) {
        return new ProcessorService(
            $container->get(ReadRequestRepositoryInterface::class),
            $container->get(WriteRequestRepositoryInterface::class)
        );
    },
];

