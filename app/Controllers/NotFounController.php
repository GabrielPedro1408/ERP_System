<?php

require_once __DIR__ . '/../../../config/Database.php';
class NotFoundController {

    public function verificacao() {
        $isLoggedIn = isset($_SESSION['id_empresa']);
        return $isLoggedIn;

    } 
}
require_once __DIR__ . '/../Views/NotFound.php';
?>