<!---Sobre la pagina de eliminar-->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

include 'conec/conectar.php';

$registro = mysqli_query($conexion, "SELECT telefono FROM tbl_contacto 
WHERE telefono ='$_REQUEST[telefono]'") or die ("problemas en el select" . mysqli_error($conexion));

if($reg=mysqli_fetch_array($registro)){
mysqli_query($conexion, "DELETE FROM tbl_contacto WHERE telefono='$_REQUEST[telefono]'") or die ("problemas en el select" . mysqli_error($conexion));

} else {
    echo "no existe el registro";
}

mysqli_close($conexion);

header ('Location: http://localhost/WEB/proyecto_buscador/');

?>
    
</body>
</html>