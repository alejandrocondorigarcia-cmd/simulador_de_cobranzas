<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Usuario;
use app\models\Factura;
use app\models\Pagos; // ✅ CAMBIADO A Pagos
use app\models\Tarifa;
use yii\web\NotFoundHttpException;

class CobranzaController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionView($codigo)
    {
        $usuario = Usuario::find()->where(['codigo' => strtoupper($codigo)])->one();
        
        if (!$usuario) {
            Yii::$app->session->setFlash('error', "El código '{$codigo}' no existe.");
            return $this->redirect(['index']);
        }

        $facturasPendientes = $usuario->getFacturasPendientes()->all();
        
        // ✅ USAMOS Pagos::find()
        $pagosRecientes = Pagos::find()
            ->where(['user_id' => $usuario->id, 'estado' => 'activo'])
            ->orderBy(['id' => SORT_DESC])
            ->limit(5)
            ->all();

        return $this->render('view', [
            'usuario' => $usuario,
            'facturasPendientes' => $facturasPendientes,
            'pagosRecientes' => $pagosRecientes,
        ]);
    }

    public function actionPagar($codigo)
    {
        $usuario = Usuario::find()->where(['codigo' => strtoupper($codigo)])->one();
        if (!$usuario) throw new NotFoundHttpException('Usuario no encontrado.');

        $monto = Yii::$app->request->post('monto');
        $tipo = Yii::$app->request->post('tipo', 'factura');

        if (!$monto || $monto <= 0) {
            Yii::$app->session->setFlash('error', 'Monto inválido.');
            return $this->redirect(['view', 'codigo' => $codigo]);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // 1. Registrar pago usando el modelo Pagos
            $pago = new Pagos();
            $pago->user_id = $usuario->id;
            $pago->monto = $monto;
            $pago->tipo = $tipo;
            $pago->fecha_pago = date('Y-m-d H:i:s');
            $pago->estado = 'activo';
            $pago->save(false);

            if ($tipo === 'reconexion') {
                $deuda = 0;
                foreach ($usuario->facturasPendientes as $f) $deuda += $f->monto_pendiente;
                
                $tarifaRec = Tarifa::find()->where(['tipo' => 'reconexion', 'activa' => 1])->one();
                $costoRec = $tarifaRec ? $tarifaRec->monto : 120.00;
                
                if ($monto < ($deuda + $costoRec)) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Monto insuficiente para reconexión.');
                    return $this->redirect(['view', 'codigo' => $codigo]);
                }

                $resto = $monto - $costoRec;
                foreach ($usuario->facturasPendientes as $f) {
                    if ($resto <= 0) break;
                    $f->pago_id = $pago->id;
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
                $usuario->estado = 'activo';
                $usuario->save(false);
            } else {
                $resto = $monto;
                foreach ($usuario->facturasPendientes as $f) {
                    if ($resto <= 0) break;
                    $f->pago_id = $pago->id;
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
                $usuario->verificarCorte();
            }

            $transaction->commit();
            Yii::$app->session->setFlash('success', "Pago de {$monto} Bs registrado correctamente.");

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Error al procesar pago.');
        }

        return $this->redirect(['view', 'codigo' => $codigo]);
    }

    public function actionAnularPago($id)
    {
        // ✅ USAMOS Pagos::findOne()
        $pago = Pagos::findOne($id);
        if (!$pago || $pago->estado === 'anulado') {
            Yii::$app->session->setFlash('error', 'Pago no válido o ya anulado.');
            return $this->redirect(['view', 'codigo' => $pago ? $pago->usuario->codigo : '']);
        }

        if ($pago->anularPago()) {
            Yii::$app->session->setFlash('success', 'Pago anulado. La deuda ha sido restaurada.');
        } else {
            Yii::$app->session->setFlash('error', 'Error al anular el pago.');
        }

        return $this->redirect(['view', 'codigo' => $pago->usuario->codigo]);
    }

    public function actionGenerarFacturas()
    {
        $mes = Yii::$app->request->post('mes');
        $anio = Yii::$app->request->post('anio');
        $lecturaActual = Yii::$app->request->post('lectura_actual');

        if (!$mes || !$anio || $lecturaActual === '') {
            Yii::$app->session->setFlash('error', 'Completa Mes, Año y Lectura Actual.');
            return $this->redirect(['index']);
        }

        $lecturaActual = (int)$lecturaActual;
        $tarifaM3 = 2.00;
        $usuariosActivos = Usuario::find()->where(['estado' => 'activo'])->all();
        $contador = 0;

        foreach ($usuariosActivos as $usuario) {
            $existe = Factura::find()->where(['user_id' => $usuario->id, 'mes' => $mes, 'anio' => $anio])->exists();
            if ($existe) continue;

            $ultima = Factura::find()->where(['user_id' => $usuario->id])->orderBy(['anio' => SORT_DESC, 'mes' => SORT_DESC])->one();
            $lecturaAnterior = $ultima ? $ultima->lectura_actual : 0;
            $consumo = max(0, $lecturaActual - $lecturaAnterior);
            $monto = $consumo * $tarifaM3;

            $factura = new Factura();
            $factura->user_id = $usuario->id;
            $factura->numero_factura = 'FAC-' . date('Ymd') . '-' . str_pad($usuario->id, 4, '0', STR_PAD_LEFT);
            $factura->mes = $mes;
            $factura->anio = $anio;
            $factura->lectura_anterior = $lecturaAnterior;
            $factura->lectura_actual = $lecturaActual;
            $factura->consumo_m3 = $consumo;
            $factura->monto_original = $monto;
            $factura->monto_pendiente = $monto;
            $factura->estado = 'pendiente';
            
            if ($factura->save()) $contador++;
        }

        Yii::$app->session->setFlash('success', "Se generaron {$contador} facturas.");
        return $this->redirect(['index']);
    }

    public function actionCrearUsuario()
    {
        $codigo = Yii::$app->request->post('codigo');
        $nombre = Yii::$app->request->post('nombre');
        $direccion = Yii::$app->request->post('direccion');

        if (!$codigo || !$nombre) {
            Yii::$app->session->setFlash('error', 'Código y nombre obligatorios.');
            return $this->redirect(['index']);
        }

        $existe = Usuario::find()->where(['codigo' => strtoupper($codigo)])->exists();
        if ($existe) {
            Yii::$app->session->setFlash('error', "Código {$codigo} ya registrado.");
            return $this->redirect(['index']);
        }

        $usuario = new Usuario();
        $usuario->codigo = strtoupper($codigo);
        $usuario->nombre = $nombre;
        $usuario->direccion = $direccion ?: 'Sin dirección';
        $usuario->estado = 'activo';

        if ($usuario->save()) {
            Yii::$app->session->setFlash('success', "Usuario {$nombre} registrado.");
        }

        return $this->redirect(['index']);
    }
}