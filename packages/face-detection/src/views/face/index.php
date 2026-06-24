<?php

declare(strict_types=1);

use packages\face\src\models\FaceCollection;
use yii\helpers\Html;

/* @var FaceCollection[] $collections */

$this->title = 'Face Collections';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="face-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Create Collection', ['create-collection'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?php if ( empty( $collections ) ): ?>
        <p>No collections yet. Create one to start storing faces.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach ( $collections as $collection ): ?>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= Html::encode( $collection->name ) ?></h5>
                        <p class="card-text"><?= Html::encode( $collection->description ) ?></p>
                        <?= Html::a( 'View', ['collection', 'id' => $collection->id], ['class' => 'btn btn-primary btn-sm'] ) ?>
                        <?= Html::a( 'Recognize', ['recognize', 'collectionId' => $collection->id], ['class' => 'btn btn-secondary btn-sm'] ) ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
