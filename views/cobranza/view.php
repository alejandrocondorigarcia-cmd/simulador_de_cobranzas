<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Cobranza: ' . $usuario->codigo;

$mesesPendientes = count($facturasPendientes);
$montoTotalDeuda = 0;
foreach ($facturasPendientes as $f) $montoTotalDeuda += $f->monto_pendiente;
?>

<!-- BUSCADOR -->
<div class="card-custom mb-4" style="display: flex; justify-content: center; padding: 15px; background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <form action="<?= Url::to(['view']) ?>" method="get" style="display: flex; width: 400px; gap: 10px;">
        <input type="text" name="codigo" class="form-control" placeholder=" Buscar otro código..." style="margin-bottom:0; border-radius: 8px;">
        <button type="submit" class="btn btn-primary" style="border-radius: 8px;">Ir</button>
    </form>
    <a href="<?= Url::to(['index']) ?>" class="btn btn-default" style="margin-left: 10px; border-radius: 8px;">🏠 Inicio</a>
</div>

<div class="row">
    <!-- IZQUIERDA: DATOS Y FACTURAS -->
    <div class="col-md-8">
        <div class="card-custom" style="background: #fff; border-radius: 12px; padding: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="row">
                <div class="col-md-8">
                    <h2 style="margin: 0; color: #1e293b; font-size: 1.8rem;">
                        <?= Html::encode($usuario->nombre) ?> 
                        <span style="background: #0f172a; color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 0.5em; vertical-align: middle;"><?= Html::encode($usuario->codigo) ?></span>
                    </h2>
                    <p style="color: #64748b; font-weight: 500; margin-top: 8px;">📍 <?= Html::encode($usuario->direccion) ?></p>
                </div>
                <div class="col-md-4 text-right">
                    <?php if ($usuario->estado === 'cortado'): ?>
                        <div class="alert-corte" style="background: #ef4444; color: white; padding: 15px; border-radius: 12px;">
                            <h3 style="margin:0; font-size: 1rem;">PASIVO A CORTE</h3>
                            <div style="font-size: 1.5rem;">⚠️</div>
                        </div>
                    <?php else: ?>
                        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; text-align: center; border: 1px solid #bbf7d0;">
                            <h3 style="margin:0; font-size: 1rem;">ACTIVO</h3>
                            <p style="margin:0; font-size: 0.8rem;">Suministro Normal</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card-custom" style="padding: 0; overflow: hidden; background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div style="background: #f8fafc; padding: 15px 20px; border-bottom: 1px solid #e2e8f0;"><strong>📊 Consumos Pendientes</strong></div>
            <table class="table-consumo" style="width: 100%; border-collapse: separate; border-spacing: 0 5px;">
                <thead>
                    <tr>
                        <th width="40" style="background: #1e293b; color: white; padding: 12px;"><input type="checkbox" checked disabled></th>
                        <th style="background: #1e293b; color: white; padding: 12px;">Fecha Lectura</th>
                        <th style="background: #1e293b; color: white; padding: 12px;">Consumo</th>
                        <th style="background: #1e293b; color: white; padding: 12px; text-align: right;">Deuda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($facturasPendientes as $f): ?>
                    <tr style="background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <td style="padding: 15px;"><input type="checkbox" checked disabled></td>
                        <td style="padding: 15px;"><strong><?= date('F', mktime(0,0,0,$f->mes,10)) ?> <?= date('d', mktime(0,0,0,$f->mes,15)) ?> (<?= substr($f->anio,-2) ?>)</strong></td>
                        <td style="padding: 15px;"><span style="font-weight:600;"><?= number_format($f->consumo_m3,0) ?> .m³</span></td>
                        <td style="padding: 15px; text-align: right; font-weight: bold; color: #ef4444;"><?= number_format($f->monto_pendiente,2) ?> Bs</td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($facturasPendientes)): ?>
                    <tr><td colspan="4" class="text-center" style="padding: 30px; color: #94a3b8;">✅ Sin deudas pendientes</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 💳 HISTORIAL DE PAGOS (CON BOTÓN ANULAR) -->
        <div class="card-custom" style="padding: 0; overflow: hidden; background: #fff; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-top: 20px;">
            <div style="background: #f8fafc; padding: 15px 20px; border-bottom: 1px solid #e2e8f0;"><strong>💳 Historial de Pagos Registrados</strong></div>
            <table class="table-consumo" style="width: 100%; border-collapse: separate; border-spacing: 0 5px;">
                <thead>
                    <tr>
                        <th style="background: #1e293b; color: white; padding: 12px;">Fecha</th>
                        <th style="background: #1e293b; color: white; padding: 12px;">Monto</th>
                        <th style="background: #1e293b; color: white; padding: 12px;">Tipo</th>
                        <th style="background: #1e293b; color: white; padding: 12px; text-align: right;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pagosRecientes as $p): ?>
                    <tr style="background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <td style="padding: 15px;"><?= date('d/m/Y H:i', strtotime($p->fecha_pago)) ?></td>
                        <td style="padding: 15px; font-weight: bold; color: #10b981;"><?= number_format($p->monto, 2) ?> Bs</td>
                        <td style="padding: 15px;"><span class="badge bg-<?= $p->tipo === 'reconexion' ? 'danger' : 'info' ?>"><?= strtoupper($p->tipo) ?></span></td>
                        <td style="padding: 15px; text-align: right;">
                            <a href="<?= Url::to(['anular-pago', 'id' => $p->id]) ?>" 
                               class="btn btn-warning btn-xs" 
                               data-confirm="¿Está seguro de ANULAR este pago? Se restaurará la deuda del usuario."
                               style="border-radius: 6px;">️ Anular Pago</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pagosRecientes)): ?>
                    <tr><td colspan="4" class="text-center" style="padding: 20px; color: #94a3b8;">No hay pagos registrados</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- DERECHA: PAGO -->
    <div class="col-md-4">
        <div class="panel-pago" style="border: 2px dashed #cbd5e1; background: #f8fafc; border-radius: 15px; padding: 30px; text-align: center;">
            <?php if ($mesesPendientes == 0): ?>
                <div style="padding: 40px 0;">
                    <div style="font-size: 5rem; margin-bottom: 10px;">✅</div>
                    <h3 style="color: #16a34a; font-weight: 900;">USUARIO AL DÍA</h3>
                    <p class="text-muted">Sin facturas pendientes.</p>
                    <hr style="border-color: #e2e8f0; margin: 20px 0;">
                    <a href="<?= Url::to(['index']) ?>" class="btn btn-default" style="width: 100%; border-radius: 8px; text-decoration: none;"> Buscar Otro</a>
                </div>
            <?php else: ?>
                <h3 style="text-transform: uppercase; color: #64748b; font-size: 0.9rem; letter-spacing: 1px;">Pagar Total</h3>
                <div class="monto-final" style="font-size: 3rem; font-weight: 900; color: #2563eb; margin: 15px 0;"><?= number_format($montoTotalDeuda, 2) ?></div>
                <div class="redondeo" style="color: #16a34a; font-weight: 600; margin-bottom: 20px;">Redondeo: Bs. <?= number_format($montoTotalDeuda + 0.02, 2) ?></div>
                <hr style="border-top: 1px dashed #cbd5e1; margin: 20px 0;">
                <p class="text-muted" style="margin:0; font-size: 0.9rem;">Deuda Meses: <strong style="color: #ef4444;"><?= $mesesPendientes ?></strong></p>

                <?php if ($usuario->estado === 'cortado'): ?>
                    <form action="<?= Url::to(['pagar', 'codigo' => $usuario->codigo]) ?>" method="post" style="margin-top: 20px;">
                        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                        <input type="hidden" name="tipo" value="reconexion">
                        <input type="number" name="monto" class="form-control" value="<?= $montoTotalDeuda + 120 ?>" style="border-radius: 8px; padding: 15px; text-align: center; font-weight: bold; border: 2px solid #ef4444; width: 100%; margin-bottom: 10px;" step="0.01" required>
                        <button type="submit" class="btn" style="width: 100%; background-color: #ef4444; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 1.1rem; font-weight: bold;">PAGAR Y REACTIVAR</button>
                    </form>
                    <p class="text-danger mt-2" style="font-size: 0.8rem; text-align: center;">* Incluye 120 Bs de reconexión</p>
                <?php else: ?>
                    <form action="<?= Url::to(['pagar', 'codigo' => $usuario->codigo]) ?>" method="post" style="margin-top: 20px;">
                        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                        <input type="hidden" name="tipo" value="factura">
                        <input type="hidden" name="monto" value="<?= $montoTotalDeuda ?>">
                        <button type="submit" class="btn" style="width: 100%; background-color: #10b981; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 1.1rem; font-weight: bold;">PAGAR AHORA (<?= number_format($montoTotalDeuda, 2) ?> Bs)</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
            <!-- 🔍 DEBUG: JSON Y CONSOLA -->
<<script>
/* 
console.log('===  DATOS DEL USUARIO ===');
console.log('Usuario:', <?= json_encode($usuario, JSON_PRETTY_PRINT) ?>);
console.log('Facturas Pendientes:', <?= json_encode($facturasPendientes, JSON_PRETTY_PRINT) ?>);
console.log('Pagos Recientes:', <?= json_encode($pagosRecientes, JSON_PRETTY_PRINT) ?>);
console.log('Total Deuda: <?= $montoTotalDeuda ?> Bs');
console.log('Meses Pendientes: <?= $mesesPendientes ?>');
*/

const datosCobranza = {
    usuario: <?= json_encode($usuario) ?>,
    facturasPendientes: <?= json_encode($facturasPendientes) ?>,
    pagosRecientes: <?= json_encode($pagosRecientes) ?>,
    resumen: {
        mesesPendientes: <?= $mesesPendientes ?>,
        montoTotalDeuda: <?= floatval($montoTotalDeuda) ?>,
        estado: '<?= $usuario->estado ?>'
    }
};

/* console.log('=== 📦 OBJETO JSON COMPLETO ==='); */
console.log(JSON.stringify(datosCobranza, null, 2));
</script>
        </div>
    </div>
</div>