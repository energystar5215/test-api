<?php

namespace app\application\http\forms;

use yii\base\Model;

class CreateRequestForm extends Model
{
    public ?int $user_id = null;
    public ?int $amount = null;
    public ?int $term = null;

    public function rules(): array
    {
        return [
            [['user_id', 'amount', 'term'], 'required', 'message' => 'Поле {attribute} обязательно для заполнения'],
            [['user_id', 'amount', 'term'], 'integer', 'message' => 'Поле {attribute} должно быть целым числом'],
            [['user_id', 'amount', 'term'], 'integer', 'min' => 1, 'message' => 'Поле {attribute} должно быть положительным числом'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'user_id' => 'Идентификатор пользователя',
            'amount' => 'Сумма займа',
            'term' => 'Срок займа',
        ];
    }

    public function loadData(array $data): bool
    {
        if (isset($data['user_id'])) {
            $this->user_id = is_numeric($data['user_id']) ? (int)$data['user_id'] : null;
        }
        if (isset($data['amount'])) {
            $this->amount = is_numeric($data['amount']) ? (int)$data['amount'] : null;
        }
        if (isset($data['term'])) {
            $this->term = is_numeric($data['term']) ? (int)$data['term'] : null;
        }
        
        return $this->validate();
    }
}

