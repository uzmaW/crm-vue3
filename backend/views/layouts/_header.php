<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
    [
        'label' => 'Home',
        'url' => ['/site/index'],
    ],
    [
        'label' => 'Tenant',
        'url' => ['/tenant/tenant/index'],
    ],
    [
        'label' => 'Page',
        'url' => ['/page/page/index'],
    ],
    [
        'label' => 'CRM',
        'url' => ['/crm/dashboard/index'],
    ],
    [
        'label' => 'AI',
        'url' => ['/ai/agent/index'],
    ],
    [
        'label' => 'RAG',
        'url' => ['/rag/rag/index'],
    ],
    [
        'label' => 'Face',
        'url' => ['/face/face/index'],
    ],
    [
        'label' => 'Upload',
        'url' => ['/upload/media/index'],
    ],
    [
        'label' => 'Login',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => Yii::$app->user->identity?->username ?? 'Account',
        'url' => ['#'],
        'visible' => !Yii::$app->user->isGuest,
        'items' => [
            [
                'label' => 'Profile',
                'url' => ['/site/index'],
            ],
            '<hr class="dropdown-divider">',
            [
                'label' => 'Logout',
                'url' => ['/site/logout'],
                'linkOptions' => [
                    'data-method' => 'post',
                ],
            ],
        ],
    ],
];
?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Html::img('@web/images/logo/logo-light.svg', [
                'alt' => Yii::$app->name,
                'class' => 'logo-light d-none d-dark-inline',
                'height' => '32',
            ]) . Html::img('@web/images/logo/logo-dark.svg', [
                'alt' => Yii::$app->name,
                'class' => 'logo-dark d-dark-none',
                'height' => '32',
            ]),
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top'],
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?= Html::button(
        '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-ghost nav-link',
            'aria-label' => 'Switch to dark mode',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
