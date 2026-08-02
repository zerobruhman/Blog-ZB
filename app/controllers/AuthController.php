<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {
    private $modeluser;

    function __construct()
    {
        $this->modeluser = new User();
    }
}
?>