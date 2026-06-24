<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-4 border-top">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <span class="text-body-secondary">&copy; <?= Html::encode( Yii::$app->name ) ?> <?= date( 'Y' ) ?></span>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="text-body-secondary">
                    Built with
                    <a href="https://www.yiiframework.com/" rel="external" class="text-decoration-none">
                        Yii2 Framework
                    </a>
                </small>
            </div>
        </div>
    </div>
</footer>
