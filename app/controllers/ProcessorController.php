<?php

namespace app\controllers;

use app\application\http\forms\ProcessRequestForm;
use app\application\services\ProcessorServiceInterface;
use OpenApi\Attributes as OA;
use Yii;
use yii\rest\Controller;
use yii\web\Response;

class ProcessorController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ProcessorServiceInterface $processorService,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    #[OA\Get(
        path: "/processor",
        summary: "Обработать заявки на займ",
        tags: ["Processor"],
        parameters: [
            new OA\Parameter(
                name: "delay",
                in: "query",
                description: "Время задержки в секундах для эмуляции обработки",
                required: false,
                schema: new OA\Schema(type: "integer", default: 5, example: 5)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Обработка завершена",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "result", type: "boolean", example: true),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: "Ошибка валидации",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "result", type: "boolean", example: false),
                        new OA\Property(property: "errors", type: "object"),
                    ]
                )
            ),
        ]
    )]
    public function actionProcess(): array
    {
        $form = new ProcessRequestForm();
        
        if (!$form->loadFromGet(Yii::$app->request->get())) {
            Yii::$app->response->statusCode = 400;
            return [
                'result' => false,
                'errors' => $form->getFirstErrors(),
            ];
        }

        try {
            $this->processorService->processRequests($form->delay);
            return ['result' => true];
        } catch (\Exception $e) {
            Yii::$app->response->statusCode = 500;
            return ['result' => false];
        }
    }
}

