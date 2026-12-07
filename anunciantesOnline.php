<?php
	session_start();
	require_once ("conexion.php");

    $cant=false;
    if (isset($_REQUEST['proceso']) && $_REQUEST['proceso'] === 'CANT') {
        $cant=true;
    } 

    $select = "SELECT u.anunciante, u.nombrerz FROM fichas u JOIN anunciantes_online o ON o.id_anunciante = u.anunciante
    WHERE o.ultima_actividad >= NOW() - INTERVAL 120 MINUTE";

    $queryOnline = mysqli_query($con,$select);
    $numrows=mysqli_num_rows($queryOnline);
    if ( $numrows == 0){
        echo '<script type="text/javascript">alert("NO HAY USUARIOS EN LINEA");</script>';
        echo '<script type="text/javascript">history.go(-1);</script>';
        exit();
    }

?>
    <html lang="es">
    <head>
        <title>Indice navegacion particular</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/fuentes.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    </head>

<?php
    $i = 0;

    if (!$cant){    
        while($row = mysqli_fetch_array($queryOnline)){
        $anunciante = $row['anunciante'];
        $nombrerz = $row['nombrerz'];
        $i++;
        echo '<div class="col-md-4 col-sm-6 col-xs-12">';
        echo '<div class="info-box">';
        echo '<span class="info-box-icon bg-aqua"><i class="fa fa-user"></i></span>';
        echo '<div class="info-box-content">';
        echo '<span class="info-box-text">'.$i.' </span>';
        echo '<span class="info-box-text">'.$nombrerz.'</span>';
        echo '<span class="info-box-number"> '.'</span>';
        echo '<span class="info-box-number">ID: '.$anunciante.'</span>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        }
    } else{
        echo '<div class="col-md-4 col-sm-6 col-xs-12">';
        echo '<div class="info-box">';
        echo '<span class="info-box-icon bg-aqua"><i class="fa fa-user"></i></span>';
        echo '<div class="info-box-content">';
        echo '<span class="info-box-text">'."ANUNCIANTES ON-LINE: ".$numrows.' </span>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
