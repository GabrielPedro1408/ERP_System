<?php
require_once __DIR__ . '/../Models/CadastroModel.php';
class CadastroController{

    private $model;

    function __construct($pdo){
        $this->model = new CadastroModel($pdo);
    }

    public function create(){
        
    }
}

?>