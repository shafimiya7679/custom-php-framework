<?php
namespace app\core;
Class Response {
    public function setStatusCode(int $code) {
        http_response_code($code);
    }

}