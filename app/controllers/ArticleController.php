<?php
require_once __DIR__ . "/../middlewares/AuthMiddleware.php";

class ArticleController {
    public function index() {
        AuthMiddleware::Check();
        require __DIR__ . "/../views/main/index.php";
    }
}
?>