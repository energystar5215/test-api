<?php

namespace app\controllers;

use OpenApi\Generator;
use Yii;
use yii\web\Controller;

class SwaggerController extends Controller
{
    public function actionIndex()
    {
        $controllersPath = __DIR__;
        $openapiPath = dirname(__DIR__) . '/openapi';
        
        $paths = [];
        if (is_dir($controllersPath)) {
            $paths[] = $controllersPath;
        }
        if (is_dir($openapiPath)) {
            $paths[] = $openapiPath;
        }
        
        if (empty($paths)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            Yii::$app->response->headers->set('Content-Type', 'application/json');
            return ['error' => 'No paths found for scanning'];
        }
        
        try {
            $openapi = Generator::scan($paths);
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            Yii::$app->response->headers->set('Content-Type', 'application/json');
            return json_decode($openapi->toJson(), true);
        } catch (\Exception $e) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            Yii::$app->response->headers->set('Content-Type', 'application/json');
            return ['error' => $e->getMessage()];
        }
    }
}
