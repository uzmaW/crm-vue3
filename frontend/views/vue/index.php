<?php

/** @var yii\web\View $this */
$this->title = 'Yii2 Vue3 Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= \yii\helpers\Html::encode($this->title) ?></title>
    <?php
    // In production, load built assets from manifest
    $assetUrl = '/vue/dist';
    ?>
    <script type="module" src="<?= $assetUrl ?>/src/main.js"></script>
</head>
<body>
    <div id="app"></div>
</body>
</html>
