<!---Esto es relativo a modificar--->

<?php

include 'conec/conectar.php';

mysqli_query($conexion, "UPDATE tbl_contacto SET telefono='$_REQUEST[numero_nuevo]' WHERE telefono='$_REQUEST[numero_viejo]'") 
or die ("problemas en el update" . mysqli_error($conexion));

echo "El numero telefonico fue modificado";

mysqli_close($conexion);

?>