<?php 
spl_autoload_register(function($class){
    $path = __DIR__ . '/../Controllers/' . $class . '.php';
    
    if (file_exists($path)){
        require $path;
    }
})
?> 