<?php
    namespace app\core;
    use app\controllers\Controller;


    class Application {
        public Router $router;
        public static string $ROOT_DIR;
        public Request $request;
        public Response $response;
        public static Application $app;
        public Controller $controller;
        public function __construct($rootPath) {
            $this->request = new Request();
            $this->response = new Response();
            $this->router = new Router($this->request, $this->response);
            self::$ROOT_DIR = $rootPath;
            self::$app = $this;
        }

        public function run() {
            $this->router->resolve();
            $this->request->getPath();
        }

        public function setController(Controller $controller) {
            $this->controller = $controller;
        }

        public function getController(): Controller {
            return $this->controller;
        }
    }
?>