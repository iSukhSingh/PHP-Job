<?php 


/**
 * @param string $path
 *  get the base path
 * funtion to get base path
 */

function basePath($path = ''){
    return __DIR__ . '/' . $path;
}


/**
 * load a view
 * @param string $name
 * 
 */


function loadView($name) {
    $viewPath = require basePath("views/{$name}.view.php");
    if(file_exists($viewPath)){
        require $viewPath;
    }
    else {
        echo "View '{$name} not found'";
    }
    }



/**
 * load a partials
 * @param string $name
 * 
 */


function loadPartial($name) {
    $partialPath = basePath("views/partials/{$name}.php");
    if(file_exists($partialPath)){
        require $partialPath;
    }
    else {
        echo "View '{$name} not found'";
    }
    
}




