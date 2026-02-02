<?
include_once __DIR__  . '/../Helpers/BuscarIdEmpresa.php';
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br

">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if(!isset($_SESSION['username'])):?>
    <div class="notfound-container" style = "text-align: center; margin-top: 50px;">
        <h1 style="color: red;">404 - Página Não Encontrada</h1>
        <p>Desculpe, a página que você está procurando não existe.</p>
        <button style="background-color: #ff0000; color: white; padding: 10px 20px; border: none; border-radius: 5px;">
            <a href="/" style="color: white; text-decoration: none;">Voltar para a página inicial</a>
        </button>
    </div>
    <?php else:?>
    <div class="notfound-container" style = "text-align: center; margin-top: 50px;">
        <h1 style="color: red;">404 - Página Não Encontrada</h1>
        <p>Desculpe, a página que você está procurando não existe.</p>
        <button style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px;">
            <a href="Dashboard" style="color: white; text-decoration: none;">Voltar para a página inicial</a>
        </button>
    </div>
    <?php endif?>
</body>
</html>