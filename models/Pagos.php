<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Pagos extends ActiveRecord
{
    // Mantenemos el nombre de la tabla en singular porque así la creamos en la BD
    public static function tableName()
    {
        return '{{%pago}}';
    }

    public function rules()
    {
        return [
            [['user_id', 'monto', 'tipo', 'fecha_pago'], 'required'],
            [['monto'], 'number', 'min' => 0.01],
            [['tipo'], 'in', 'range' => ['factura', 'reconexion']],
            [['estado'], 'in', 'range' => ['activo', 'anulado']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function getUsuario()
    {
        return $this->hasOne(Usuario::class, ['id' => 'user_id']);
    }

    // Relación con las facturas que cubrió este pago
    public function getFacturas()
    {
        return $this->hasMany(Factura::class, ['pago_id' => 'id']);
    }

    // 🗑️ ANULAR PAGO (Revierte la deuda automáticamente)
    public function anularPago()
    {
        if ($this->estado === 'anulado') return false;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Revertir estado de las facturas asociadas
            foreach ($this->facturas as $factura) {
                $factura->estado = 'pendiente';
                $factura->monto_pendiente = $factura->monto_original;
                $factura->pago_id = null;
                $factura->save(false);
            }

            // Marcar este pago como anulado
            $this->estado = 'anulado';
            $this->save(false);

            // Recalcular si el usuario debe entrar en corte
            $this->usuario->verificarCorte();

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Error al anular pago ID {$this->id}: " . $e->getMessage());
            return false;
        }
    }
}