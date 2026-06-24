<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use frontend\assets\AppAsset;

AppAsset::register( $this );

$this->registerCsrfMetaTags();
$this->registerMetaTag(
    ['charset' => Yii::$app->charset],
    'charset',
);
$this->registerMetaTag(
    [
        'name' => 'viewport',
        'content' => 'width=device-width, initial-scale=1',
    ],
);
if ( !empty( $this->params['meta_description'] ) )
{
    $this->registerMetaTag(
        [
            'name' => 'description',
            'content' => $this->params['meta_description'],
        ],
    );
}
if ( !empty( $this->params['meta_keywords'] ) )
{
    $this->registerMetaTag(
        [
            'name' => 'keywords',
            'content' => $this->params['meta_keywords'],
        ],
    );
}
$this->registerLinkTag(
    [
        'rel' => 'icon',
        'type' => 'image/x-icon',
        'href' => Yii::getAlias( '@web/images/logo/logo-icon.svg' ),
    ],
);
$this->registerLinkTag(
    [
        'rel' => 'preconnect',
        'href' => 'https://fonts.googleapis.com',
    ],
);
$this->registerLinkTag(
    [
        'rel' => 'preconnect',
        'href' => 'https://fonts.gstatic.com',
        'crossorigin' => '',
    ],
);
$this->registerCssFile(
    'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
    ['position' => \yii\web\View::POS_HEAD],
);
$this->registerCssFile(
    '@web/css/design-system.css',
    ['position' => \yii\web\View::POS_HEAD],
);
