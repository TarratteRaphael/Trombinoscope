<?php 

function db() {
    try {
    $host = 'localhost';
    $dbname = 'Trombinoscope_LA_MANU';
    $user = 'root';
    $password = '';

    $options = [
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
    ];

    $dsn = 'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8';
    $db = new PDO($dsn, $user, $password, $options);
    return $db;
    }
    catch (PDOException $error) {
        var_dump($error);
        die;
    }
}




?>