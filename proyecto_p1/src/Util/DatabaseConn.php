<?php
namespace App\Util;
use Nette\Database\Connection;
class DatabaseConn{
    public static function getConn(){
        $dsn = "mysql:host=127.0.0.1;dbname=bd_proyecto_10531725";
        $user ="root";
        $password = "";
        $database = new Connection($dsn, $user, $password);
        return $database;
    }
}
