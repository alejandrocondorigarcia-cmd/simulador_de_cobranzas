<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Buscar Usuario - EMSABAV';
?>

<div class="container" style="margin-top: 60px;">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="card-custom text-center" style="padding: 40px; background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div style="font-size: 4rem; margin-bottom: 20px;">💧</div>
                <h2 style="color: #1e293b; font-weight: 800; margin-bottom: 10px;">SIMULADOR DE COBROS EMSABAV</h2>
                <p class="text-muted" style="font-size: 1.1rem; margin-bottom: 40px;">Ingrese el código del usuario para consultar su estado de cuenta y cobrar.</p>
                
                <div style="margin-bottom: 30px;">
                    <?= Html::beginForm(['view'], 'get', ['style' => 'display: flex; justify-content: center; gap: 15px; max-width: 600px; margin: 0 auto;']) ?>
                        <div class="form-group" style="width: 300px; margin-bottom: 0;">
                            <?= Html::textInput('codigo', '', [
                                'class' => 'form-control', 
                                'placeholder' => 'Código (Ej: U001)', 
                                'style' => 'height: 55px; font-size: 1.3rem; text-align: center; text-transform: uppercase; border-radius: 10px; border: 2px solid #cbd5e1; box-shadow: none;'
                            ]) ?>
                        </div>
                        <?= Html::submitButton('CONSULTAR DEUDA', [
                            'class' => 'btn btn-primary', 
                            'style' => 'height: 55px; padding: 0 35px; font-size: 1.1rem; font-weight: bold; border-radius: 10px; background-color: #2563eb; border: none; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);'
                        ]) ?>
                    <?= Html::endForm() ?>
                </div>

                <div class="row" style="margin-top: 50px; border-top: 1px solid #e2e8f0; padding-top: 30px;">
                    <div class="col-sm-6">
                        <div class="panel panel-default" style="border-radius: 8px; padding: 20px; height: 100%;">
                            <h4 style="margin-top: 0; color: #1e293b;">➕ Nuevo Usuario</h4>
                            <?= Html::beginForm(['crear-usuario'], 'post') ?>
                                <div class="form-group">
                                    <?= Html::textInput('codigo', '', ['class' => 'form-control', 'placeholder' => 'Código (ej: U003)']) ?>
                                </div>
                                <div class="form-group">
                                    <?= Html::textInput('nombre', '', ['class' => 'form-control', 'placeholder' => 'Nombre Completo']) ?>
                                </div>
                                <div class="form-group">
                                    <?= Html::textInput('direccion', '', ['class' => 'form-control', 'placeholder' => 'Dirección']) ?>
                                </div>
                                <?= Html::submitButton('Registrar Usuario', ['class' => 'btn btn-success btn-block']) ?>
                            <?= Html::endForm() ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="panel panel-warning" style="border-radius: 8px; padding: 20px; height: 100%;">
                            <h4 style="margin-top: 0; color: #1e293b;">📄 Generar Facturas</h4>
                            <?= Html::beginForm(['generar-facturas'], 'post') ?>
                                <div class="form-group">
                                    <?= Html::input('number', 'mes', date('n'), ['class' => 'form-control', 'min' => 1, 'max' => 12, 'placeholder' => 'Mes (1-12)']) ?>
                                </div>
                                <div class="form-group">
                                    <?= Html::input('number', 'anio', date('Y'), ['class' => 'form-control', 'placeholder' => 'Año']) ?>
                                </div>
                                <div class="form-group">
                                    <?= Html::input('number', 'lectura_actual', '', ['class' => 'form-control', 'placeholder' => 'Lectura Actual del Medidor', 'min' => 0]) ?>
                                </div>
                                <?= Html::submitButton('Generar para Usuarios Activos', ['class' => 'btn btn-warning btn-block']) ?>
                            <?= Html::endForm() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>