<!---Esto es relativo a consultar--->

<?php

include 'conec/conectar.php';

$registro = mysqli_query($conexion, "SELECT * FROM tbl_contacto WHERE telefono='$_REQUEST[telefono]'") or die ("problema en el select: " . mysqli_error($conexion));

if($reg=mysqli_fetch_array($registro)){


?>

<form action="pagina3.php" method="post">

<label for="">Ingrese nuevo número</label>

<input type="text" name="numero_nuevo" value="<?php echo $reg['telefono']?>">

<!---Estoy modificando el numero nuevo por el viejo y hay que esconder el número viejo. Para ello:-->

<input type="hidden" name="numero_viejo" value="<?php echo $reg['telefono']?>">

<button type="submit">Modificar</button>


</form>

<?php


}else{
    echo "no existe el número que quiere modificar";
}

?>