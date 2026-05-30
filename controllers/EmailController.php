<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\services\EmailService;

class EmailController extends Controller
{
    public $enableCsrfValidation = false;

    private $emailService;

    public function __construct($id, $module, EmailService $emailService, $config = [])
    {
        $this->emailService = $emailService;
        parent::__construct($id, $module, $config);
    }

    public function beforeAction($action)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    public function actionSend()
    {
        $data = Yii::$app->request->bodyParams;

        $to = $data['to'] ?? null;
        $subject = $data['subject'] ?? 'No Subject';
        $body = $data['body'] ?? '';

        if (!$to) {
            return ['success' => false, 'message' => 'Email is required'];
        }

        $result = $this->emailService->send($to, $subject, $body);

        return [
            'success' => $result,
            'message' => $result ? 'Email sent' : 'Failed to send email'
        ];
    }
}