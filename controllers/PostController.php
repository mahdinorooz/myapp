<?php

namespace app\controllers;


use yii\web\Controller;
use yii\web\Response;
use Yii;
use app\services\PostService;

class PostController extends Controller
{
    private $service;
    public $enableCsrfValidation = false;

    public function __construct($id, $module, PostService $service, $config = [])
    {
        $this->service = $service;
        parent::__construct($id, $module, $config);
    }

    public function beforeAction($action)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        return $this->service->getAll();
    }

    public function actionView($id)
    {
        return $this->service->getById($id);
    }

    public function actionCreate()
    {
        return $this->service->create(Yii::$app->request->post());
    }

    public function actionUpdate($id)
    {
        return $this->service->update($id, Yii::$app->request->bodyParams);
    }

    public function actionDelete($id)
    {
        return $this->service->delete($id);
    }
}