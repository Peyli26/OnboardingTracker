<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;


$this->render('_head');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="russian" class="h-100" data-bs-theme="light" style="color-scheme: light;">
<head>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title) ?></title>
</head>
<body class="d-flex flex-column h-100">
<?= $this->render('_header') ?>

<?php $this->beginBody() ?>

<main id="main" class="flex-grow-1 px-3" role="main">
    <div class="container">
        <div class="row shadow-sm p-3 rounded-3 bg-white">
            <div class="col-12 p-0">
                <?= Alert::widget() ?>
                <?= $content ?>
            </div>
        </div>
    </div>
</main>

<?= $this->render('_footer') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
