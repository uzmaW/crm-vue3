<?php

declare(strict_types=1);

use packages\face\src\models\Face;
use packages\face\src\models\FaceCollection;
use yii\helpers\Html;

/* @var FaceCollection $collection */
/* @var Face[] $faces */

$this->title = $collection->name;
$this->params['breadcrumbs'][] = ['label' => 'Faces', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="face-collection">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <p><?= Html::encode( $collection->description ) ?></p>

    <?= Html::a( 'Add Face', ['add-face', 'collectionId' => $collection->id], ['class' => 'btn btn-success mb-3'] ) ?>
    <?= Html::a( 'Recognize', ['recognize', 'collectionId' => $collection->id], ['class' => 'btn btn-secondary mb-3'] ) ?>

    <?php if ( empty( $faces ) ): ?>
        <p>No faces in this collection yet.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach ( $faces as $face ): ?>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <?php if ( $face->image_path ): ?>
                        <img src="<?= Html::encode( $face->getImageUrl() ) ?>" class="card-img-top" alt="<?= Html::encode( $face->label ) ?>" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <h6 class="card-title"><?= Html::encode( $face->label ) ?></h6>
                        <small class="text-muted"><?= $face->created_at ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
