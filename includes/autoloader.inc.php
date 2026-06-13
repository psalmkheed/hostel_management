<?php
if (!function_exists('myAutoLoader')) {

function myAutoLoader(string $className)
{
      $extension = ".class.php";
      $fullPath = dirname(__DIR__) . "/classes/" . $className . $extension;

      if (!file_exists($fullPath)) {
            return false;
      }

      include_once $fullPath;
      return true;
}
spl_autoload_register("myAutoLoader");
}
