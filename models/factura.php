<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Factura extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%factura}}';
    }

    public function rules()
    {
        return [
            [['user_id', 'numero_factura', 'mes', 'anio', 'monto_original'], 'required'],
            [['mes'], 'integer', 'min' => 1, 'max' => 12],
            [['anio'], 'integer', 'min' => 2020],
            [['estado'], 'in', 'range' => ['pendiente', 'pagado', 'anulado']],
            [['monto_original', 'monto_pendiente'], 'number', 'min' => 0],
            [['lectura_anterior', 'lectura_actual'], 'integer', 'min' => 0],
            [['consumo_m3'], 'number', 'min' => 0],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['id' => 'user_id']);
    }

    public function anular()
    {
        if ($this->estado !== 'pendiente') {
            return false;
        }
        $this->estado = 'anulado';
        $this->monto_pendiente = 0;
        $resultado = $this->save(false);
        
        if ($resultado) {
            $this->usuario->verificarCorte();
        }
        return $resultado;
    }
}