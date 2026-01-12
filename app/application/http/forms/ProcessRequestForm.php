<?php

namespace app\application\http\forms;

use yii\base\Model;

class ProcessRequestForm extends Model
{
    public int $delay = 5;

    public function rules(): array
    {
        return [
            [['delay'], 'integer', 'message' => 'Параметр delay должен быть целым числом'],
            [['delay'], 'integer', 'min' => 0, 'message' => 'Параметр delay должен быть неотрицательным числом'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'delay' => 'Задержка обработки',
        ];
    }

    public function loadFromGet(array $params): bool
    {
        $this->delay = isset($params['delay']) ? (int)$params['delay'] : 5;
        return $this->validate();
    }
}

