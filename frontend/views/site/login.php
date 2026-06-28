<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/* @var yii\bootstrap5\ActiveForm $form */
/* @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login to your account';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Log in to access your Nexus application account.';
$this->params['meta_keywords'] = 'crm, login, sign in, authentication';
$htmlIcon = <<<HTML
    {label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
    HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-login d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 overflow-hidden login-split-card">
        <div class="row g-0">

            <!-- Brand panel -->
            <div class="col-md-5 d-none d-md-flex login-brand-panel text-white">
                <div class="d-flex flex-column justify-content-between p-4 p-lg-5 w-100">
                    <div class="login-brand-logo">
                        <?= Html::img(
                            Yii::getAlias( '@web/images/logo/logo-icon.svg' ),
                            [
                                'alt' => 'Nexus',
                                'height' => 48,
                            ],
                        ) ?>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-3 login-brand-title">
                            Welcome<br>Back
                        </h2>
                        <p class="mb-0 login-brand-text">
                            Log in to access your Nexus application and manage your account.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form panel -->
            <div class="col-md-7">
                <div class="login-form">
                    <div class="text-center mb-4">
                        <!-- Mobile-only logo -->
                        <div class="d-md-none mb-3">
                            <?= Html::img(
                                Yii::getAlias( '@web/images/logo/logo-light.svg' ),
                                [
                                    'alt' => 'Nexus',
                                    'class' => 'd-dark-none',
                                    'height' => 36,
                                ],
                            ) ?>
                            <?= Html::img(
                                Yii::getAlias( '@web/images/logo/logo-dark.svg' ),
                                [
                                    'alt' => 'Nexus',
                                    'class' => 'd-dark-inline',
                                    'height' => 36,
                                ],
                            ) ?>
                        </div>
                        <h1 class="h3 fw-bold mb-1"><?= Html::encode( $this->title ) ?></h1>
                        <p class="text-body-secondary small">Enter your credentials to continue</p>
                    </div>

                    <?php $form = ActiveForm::begin( ['id' => 'login-form'] ); ?>

                    <div class="mb-3">
                        <?= $form->field( $model, 'username', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf( $htmlIcon, '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>' ),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'username',
                                'autofocus' => true,
                            ],
                        ] )->textInput()->label( 'Your Username', $labelOptions ) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field( $model, 'password', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf( $htmlIcon, '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>' ),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Password',
                            ],
                        ] )->passwordInput()->label( 'Your Password', $labelOptions ) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field( $model, 'rememberMe' )->checkbox() ?>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton(
                            'Login',
                            [
                                'class' => 'btn btn-primary btn-lg text-white',
                                'name' => 'login-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-body-secondary text-center mt-3 small">
                        <?= Html::a( 'Forgot your password?', ['site/request-password-reset'] ) ?>
                        <span class="mx-1">&middot;</span>
                        <?= Html::a( 'Resend verification email', ['site/resend-verification-email'] ) ?>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
