<?php

declare(strict_types=1);

use packages\face\src\models\Face;
use packages\face\src\services\FaceDetectorFactory;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var Face|null $match */
/** @var string $status */

$this->title = 'Recognition Result';
$this->params['breadcrumbs'][] = ['label' => 'Faces', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="face-result">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($status === 'recognized' && $match !== null): ?>
        <div class="alert alert-success">
            <h4>Face Recognized!</h4>
            <p>Label: <strong><?= Html::encode($match->label) ?></strong></p>
        </div>

        <?php if ($match->image_path): ?>
        <div class="mb-3">
            <img src="<?= Html::encode($match->getImageUrl()) ?>" class="img-fluid" style="max-width: 300px;" alt="Recognized face">
        </div>
        <?php endif; ?>

        <p>Collection: <?= Html::encode($match->collection?->name) ?></p>
    <?php else: ?>
        <div class="alert alert-warning">
            <h4>Face Not Recognized</h4>
            <p>No matching face found in the collection.</p>
        </div>
    <?php endif; ?>

    <?= Html::a('Back to Collections', ['index'], ['class' => 'btn btn-primary']) ?>
</div>
