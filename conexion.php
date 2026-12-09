<?php

$host = $_SERVER['HTTP_HOST'] ?? '';

switch ($host) {

    case 'localhost':
        // LOCAL XAMPP
        require_once __DIR__ . '/config/local.php';
        break;

    case 'test.plusdata.info':
        // TESTING
        require_once __DIR__ . '/config/testing.php';
        break;

    case 'plusdata.info':
    case 'www.plusdata.info':
        // PRODUCCIÓN
        require_once __DIR__ . '/config/produccion.php';
        break;

    default:

        die('Entorno no reconocido: ' . $host);
}

$con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$con) {
    die('Error de conexión: ' . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8');
