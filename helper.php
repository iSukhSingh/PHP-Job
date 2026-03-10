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
 * Load a view
 * 
 * @param string $name
 * @return void
 * 
 */
function loadView($name, $data = [])
{
  $viewPath = basePath("views/{$name}.view.php");
  
  if (file_exists($viewPath)) {
    extract($data);
    require $viewPath;
  } else {
    echo "View '{$name} not found!'";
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




/**
 * 
 * inspect a value and die 
 */

function inspect($value) {
    echo '<pre>';
    var_dump($value);
    echo'</pre>';
}


/**
 * 
 * inspect a value and die 
 */

function inspectAndDie($value) {
    echo '<pre>';
    Die(var_dump($value));
    echo'</pre>';
}