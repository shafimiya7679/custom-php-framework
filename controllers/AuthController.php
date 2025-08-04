<?php

namespace app\controllers;
use app\core\Application;
use app\controllers\Controller;
use app\core\Request;
use app\core\Response;

class AuthController extends Controller {

    public function login(Request $request) {
        $this->setLayout('auth');
        return $this->render('login');
    }

    public function register(Request $request) {
        $this->setLayout('auth');

        if($request->isPost()) {
            return "User registered successfully!";
        }
        return $this->render('register');
    }

    public function logout() {
        Application::$app->session->remove('user');
        Application::$app->response->setStatusCode(200);
        return $this->render('logout');
    }
}