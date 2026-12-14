<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;

class RegisterForm extends Model
{

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'user';

    /**
     * @return array the validation rules.
     */
    public function rules(): array
    {
        return [
            [['name', 'email', 'password'], 'required', 'message' => 'Обязательное поле'],

            ['name', 'match', 'pattern' => '/^[а-яёА-ЯЁ\s-]+$/u', 'message' => 'ФИО должно иметь только кириллицу'],
            ['name', 'string', 'max' => 60, 'tooLong' => 'ФИО должно быть меньше 60 символов'],

            ['email', 'string', 'max' => 50, 'tooLong' => 'Почта должна быть меньше 50 символов'],
            [['email'], 'email', 'message' => 'Введите почту'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email', 'message' => 'Пользователь с такой почтой уже существует'],

            ['password', 'string', 'min' => 6, 'tooShort' => 'Пароль должен быть больше 6 символов'],
            ['password', 'match', 'pattern' => '/^(?=.*[A-Za-z])(?=.*[0-9])(?=.*!).+$/', 'message' => 'Пароль должен содержать латинские буквы, цифры и знак !',
            ],

            [['role'], 'default', 'value' => 'user'],
        ];
    }

    public function register()
    {
        if (!$this->validate()) {
            return null;
        }

        $model = new User();

        $model->name = $this->name;
        $model->email = $this->email;
        $model->role = $this->role;
        $model->password = Yii::$app->getSecurity()->generatePasswordHash($this->password);

        return $model->save() ? $model : null;
    }

}
