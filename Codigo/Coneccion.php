<<?php 
    $host ="localhost";
    $user ="root";
    $pass ="";
    $db="besos_de_azucar";

    $con = mysqli_connect($host,$user,$pass,$db)or die("Problemas al Conectar");
 mysqli_select_db($con,$db)or die("problemas al conectar con la base de datos");

    $nombre=$_POST['name'];
    $correo=$_POST['email'];
    $mensaje=$_POST['message'];

    $sql="INSERT INTO contactanos VALUES('$nombre',
                                         '$correo',
                                         '$mensaje')";

    $ejecutar=mysqli_query($con,$sql);

    if (!$ejecutar) {
        echo "Hubo un error";
    } else {
        echo "Datos guardados correctamente <br><a href='../index.html'>Volver</a>";
    }
 ?>