<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Usuario extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%usuario}}';
    }

    public function rules()
    {
        return [
            [['codigo', 'nombre', 'direccion'], 'required'],
            [['codigo'], 'unique'],
            [['estado'], 'in', 'range' => ['activo', 'cortado']],
        ];
    }

    public function getFacturas()
    {
        return $this->hasMany(Factura::class, ['user_id' => 'id']);
    }

    public function getFacturasPendientes()
    {
        return $this->hasMany(Factura::class, ['user_id' => 'id'])
            ->andWhere(['estado' => 'pendiente'])
            ->andWhere(['>', 'monto_pendiente', 0])
            ->orderBy(['anio' => SORT_ASC, 'mes' => SORT_ASC]);
    }

    public function verificarCorte()
    {
        $countPendientes = $this->getFacturasPendientes()->count();
        
        if ($countPendientes >= 3 && $this->estado === 'activo') {
            $this->estado = 'cortado';
            $this->save(false);
            return true;
        }
        return false;
    }

    public function reconectar($montoPagado)
    {
        if ($this->estado !== 'cortado') {
            return ['success' => false, 'message' => 'El usuario no está cortado.'];
        }

        $deuda = 0;
        foreach ($this->facturasPendientes as $f) {
            $deuda += $f->monto_pendiente;
        }

        $tarifaReconexion = Tarifa::find()->where(['tipo' => 'reconexion', 'activa' => 1])->one();
        $costoReconexion = $tarifaReconexion ? $tarifaReconexion->monto : 120.00;

        $totalRequerido = $deuda + $costoReconexion;

        if ($montoPagado < $totalRequerido) {
            return [
                'success' => false, 
                'message' => "Monto insuficiente. Debe pagar {$totalRequerido} Bs (Deuda: {$deuda} + Reconexión: {$costoReconexion})."
            ];
        }

        $resto = $montoPagado - $costoReconexion;
        foreach ($this->facturasPendientes as $f) {
            if ($resto <= 0) break;
            
            if ($resto >= $f->monto_pendiente) {
                $resto -= $f->monto_pendiente;
                $f->monto_pendiente = 0;
                $f->estado = 'pagado';
            } else {
                $f->monto_pendiente -= $resto;
                $resto = 0;
            }
            $f->save(false);
        }

        $this->estado = 'activo';
        $this->save(false);

        return ['success' => true, 'message' => 'Usuario reconectado exitosamente.'];
    }
}