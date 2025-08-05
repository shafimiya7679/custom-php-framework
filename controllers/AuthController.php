<?php

namespace app\controllers;
use app\core\Application;
use app\controllers\Controller;
use app\core\Request;
use app\core\Response;
use app\models\RegisterModel;

class AuthController extends Controller {

    public function login(Request $request) {
        $this->setLayout('auth');
        return $this->render('login');
    }

    public function register(Request $request) {
        if($request->isPost()) {
            $errors = [];
            $registerModel = new RegisterModel();

            $registerModel->loadData($request->getBody());

            
            if($registerModel->validate($errors) && $registerModel->register()) {     
                return 'Success';
            } 

            echo "<pre>";
            var_dump($registerModel->errors);
            echo "</pre>";

            return $this->render('register', [
                'model' => $registerModel,
            ]);
        }

        $this->setLayout('auth');
        return $this->render('register');
    }

    public function logout() {
        // Application::$app->session->remove('user');
        Application::$app->response->setStatusCode(200);
        return $this->render('logout');
    }
}