<?php

namespace app\controllers;

use app\application\http\forms\CreateRequestForm;
use app\application\services\RequestServiceInterface;
use app\infrastructure\dto\CreateRequestDto;
use OpenApi\Attributes as OA;
use Yii;
use yii\rest\Controller;
use yii\web\Response;

class RequestController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly RequestServiceInterface $requestService,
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

    #[OA\Post(
        path: "/requests",
        summary: "Создать новую заявку на займ",
        tags: ["Requests"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["user_id", "amount", "term"],
                properties: [
                    new OA\Property(property: "user_id", type: "integer", description: "Идентификатор пользователя", example: 1),
                    new OA\Property(property: "amount", type: "integer", description: "Сумма займа", example: 3000),
                    new OA\Property(property: "term", type: "integer", description: "Срок займа в днях", example: 30),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Заявка успешно создана",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "result", type: "boolean", example: true),
                        new OA\Property(property: "id", type: "integer", example: 42),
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
    public function actionCreate(): array
    {
        $form = new CreateRequestForm();
        
        if (!$form->loadData(Yii::$app->request->getBodyParams())) {
            Yii::$app->response->statusCode = 400;
            return [
                'result' => false,
                'errors' => $form->getFirstErrors(),
            ];
        }

        try {
            $dto = new CreateRequestDto(
                $form->user_id ?? 0,
                $form->amount ?? 0,
                $form->term ?? 0
            );
            $loanRequest = $this->requestService->createRequest($dto);

            Yii::$app->response->statusCode = 201;
            return [
                'result' => true,
                'id' => $loanRequest->getId(),
            ];
        } catch (\RuntimeException $e) {
            Yii::$app->response->statusCode = 400;
            return ['result' => false];
        } catch (\Exception $e) {
            Yii::$app->response->statusCode = 400;
            return ['result' => false];
        }
    }
}

