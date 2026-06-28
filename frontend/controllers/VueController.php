<?php

declare(strict_types=1);

namespace frontend\controllers;

use yii\web\Controller;
use yii\web\Response;

class VueController extends Controller
{
    public $layout = false;

    public function behaviors(): array
    {
        return [];
    }

    public function actionIndex(): string
    {
        return $this->render('../vue/index');
    }

    /**
     * Catch-all route for Vue SPA - handles all client-side routes
     */
    public function actionCatchAll(): string
    {
        $this->response->format = Response::FORMAT_HTML;
        return $this->render('../vue/index');
    }
}
