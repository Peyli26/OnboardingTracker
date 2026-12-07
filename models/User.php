<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $role
 */
class User extends ActiveRecord implements IdentityInterface
{
    public string $authKey = '';
    public string $accessToken = '';
    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id): static|null
    {
        return static::findOne($id);
    }

    public function rules(): array
    {
        return [
            [['name', 'email', 'password'], 'required', 'message' => 'Обязательное поле'],

            ['name', 'match', 'pattern' => '/^[а-яёА-ЯЁ\s-]+$/u', 'message' => 'ФИО должно иметь только кириллицу'],
            ['name', 'string', 'max' => 60, 'tooLong' => 'ФИО должно быть меньше 60 символов'],

            ['email', 'string', 'max' => 50, 'tooLong' => 'Почта должна быть меньше 50 символов'],
            [['email'], 'email', 'message' => 'Введите почту'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email', 'message' => 'Пользователь с такой почтой уже существует'],

            [['role'], 'string', 'max' => 5],
            [['role'], 'default', 'value' => 'user'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'ФИО'),
            'email' => Yii::t('app', 'Email'),
            'password' => Yii::t('app', 'Пароль'),
            'role' => Yii::t('app', 'Роль'),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null): static|null
    {
        return null;
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByEmail(string $email): static|null
    {
        return static::findOne(['email' => $email]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): int|string
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey): bool
    {
        return false;
    }
}
