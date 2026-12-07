<?php

$host = $_SERVER['HTTP_HOST'] ?? '';

switch ($host) {

    case 'localhost':

        // LOCAL XAMPP
        define('DB_HOST', 'localhost');
        define('DB_USER', 'qafk337');
        define('DB_PASS', 'Miguel2206');
        define('DB_NAME', 'qafk337');
        break;

    case 'test.plusdata.info':

        // TESTING
        define('DB_HOST', 'localhost');
        define('DB_USER', 'plusdataTestDB');
        define('DB_PASS', 'Marce3145_');
        define('DB_NAME', 'plusdataTestDB');
        break;

    case 'plusdata.info':
    case 'www.plusdata.info':

        // PRODUCCIÓN
        define('DB_HOST', 'localhost');
        define('DB_USER', 'plusdataAdmDB');
        define('DB_PASS', '6Xe#4p4o7');
        define('DB_NAME', 'plusdataDB');
        break;

    default:

        die('Entorno no reconocido: ' . $host);
}

$con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$con) {
    die('Error de conexión: ' . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8');
