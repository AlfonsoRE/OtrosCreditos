<?php
@session_start();
if(isset($_SESSION['login'])){
?>
<html>
<meta http-equiv="Content-type" content="text/html; charset=utf-8">
<HEAD><TITLE>Actividades Complementarias</TITLE></HEAD>

<BODY>
<link rel="StyleSheet" type="text/css" href="stilo.css" media="screen" title="Normal" />
 
<div id="encabezado">
 <h1 class="sitio_nombre">Actividades </h1>
 
 <h1 class="slogan">Complementarias</h1>
</div>

<div id="publicacion">
<center><h2 class="titulo">Elija una de las opciones:</h2></center>
</div>

<br>
<br>
<br>

<center><a href="opcionregistro.php"><img src="imagenes/REGISTRO.jpg" alt="imagen" /> </a></center>

<br>
<center><a href="opcionbusqueda.php"> <img src="imagenes/BUSCAR.jpg" alt="imagen" /> </a></center>



<center><a href="logout.php">Cerrar sesion</a></center>




<center>
<h5 align="center"></h5>
<div id="fb-root"></div>


</center>

</BODY>
</html>
<?php
}
else{
	header("Location: index.html");
}
?>