<?php

include 'conectar.php';

//Tomamos los datos de la BD. Para ello importante poner el nombre de la tabla "tbl_contacto" y sus campos: nombres, apellidos...

mysqli_query($conexion, "INSERT INTO tbl_contacto (nombres,apellidos,direccion,telefono,fecha_de_naci) 
VALUES ('$_REQUEST[nombres]','$_REQUEST[apellidos]','$_REQUEST[direccion]','$_REQUEST[telefono]','$_REQUEST[fecha_de_naci]')") 
or die ("problemas en el select" . mysqli_error($conexion));

mysqli_close($conexion);

header ('Location: http://localhost/WEB/proyecto_buscador/');

?>