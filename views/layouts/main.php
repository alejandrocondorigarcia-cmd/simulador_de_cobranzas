<?php
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use yii\helpers\Url;

/* @var $this \yii\web\View */
/* @var $content string */

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> - EMSABAV</title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="d-flex" style="min-height: 100vh;">
    <!-- MENÚ LATERAL (Izquierda) - SOLO UNA OPCIÓN -->
    <div class="sidebar-menu" style="width: 250px; flex-shrink: 0; background-color: #1e293b; min-height: 100vh;">
        <div class="text-center mb-4" style="padding: 30px 20px;">
            <h3 style="color: white; font-weight: 800; margin: 0; font-size: 1.8rem;">💧 EMSABAV</h3>
            <small style="color: #94a3b8;">Simulador de Cobros</small>
        </div>
        <nav>
            <a href="<?= Url::to(['cobranza/index']) ?>" style="color: #cbd5e1; padding: 15px 20px; display: block; text-decoration: none; border-left: 3px solid transparent; <?= Yii::$app->controller->action->id == 'index' ? 'background-color: #334155; color: #fff; border-left: 3px solid #3b82f6;' : '' ?>">
                🏠 Inicio / Usuarios
            </a>
        </nav>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div style="flex-grow: 1; background-color: #f4f6f9;">
        
        <!-- HEADER SUPERIOR -->
        <div class="top-header" style="background-color: #fff; padding: 15px 30px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: flex-end; align-items: center;">
            <div class="user-badge" style="background-color: #f1f5f9; padding: 5px 15px; border-radius: 20px; color: #64748b; font-size: 0.9rem;">
                👤 <strong>Operador Caja</strong> | <span style="color: #10b981;">En Línea</span>
            </div>
            <a href="#" class="btn btn-sm btn-outline-danger ml-3" style="margin-left: 15px; color: #ef4444; text-decoration: none; padding: 5px 15px; border: 1px solid #ef4444; border-radius: 6px;">Salir</a>
        </div>

        <div style="padding: 30px;">
            <!-- Flash Messages -->
            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" style="background: #d1fae5; color: #065f46; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0;">
                    <?= Yii::$app->session->getFlash('success') ?>
                    <button type="button" class="close" data-dismiss="alert" style="float: right; background: none; border: none; font-size: 1.5rem;">&times;</button>
                </div>
            <?php endif; ?>
            
            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" style="background: #fee2e2; color: #991b1b; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fecaca;">
                    <?= Yii::$app->session->getFlash('error') ?>
                    <button type="button" class="close" data-dismiss="alert" style="float: right; background: none; border: none; font-size: 1.5rem;">&times;</button>
                </div>
            <?php endif; ?>
            
            <?= $content ?>
        </div>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>