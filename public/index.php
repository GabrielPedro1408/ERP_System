<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/../app/Helpers/Autoload.php';
require __DIR__ . '/../config/Database.php';
/* login */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
/* Login */
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $controller = new LoginController($pdo);
    if ($uri === '/Entrar') {
        $controller->autenticar();
    }
}
/* paginas */
switch($uri){  
    case "/": /* Home */
        require __DIR__ . '/../app/Views/Index.php';
        break;
    case '/Cadastro': /* Cadastro */
        require __DIR__ . '/../app/Views/Cadastro.php';
        break;
    case '/Login': /* Login */
        require __DIR__ . '/../app/Views/Login.php';
        break;
    case '/Dashboard': /* Dashboard */
        require __DIR__ .'/../app/Views/Dashboard.php';
        break;
    case '/Contas': /* Listagem Contas */
        require __DIR__ .'/../app/Views/ListagemContas/ListagemContas.php';
        break;
    
    default:
        require __DIR__ . '/../app/Views/NotFound.php';
}




?>