<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Tarifa extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%tarifa}}';
    }
}