<?php
@session_start();
if(isset($_SESSION['login'])){
?>
<?php
?>

<html>
<HEAD><TITLE>Opcion registro</TITLE></HEAD>

<BODY>
<link rel="StyleSheet" type="text/css" href="stilo.css" media="screen" title="Normal" />
 
<div id="encabezado">
 <h1 class="sitio_nombre">REGISTRO DE </h1>
 <h1 class="slogan">ALUMNOS</h1>
</div>

<div id="publicacion">
<center><h2 class="titulo">ACTIVIDADES DE REGISTRO:</h2></center>
</div>

<center>
<a href="tutoria1.php"><img src="imagenes/tutoria1.jpg" alt="imagen" /></a>
<a href="tutoria2.php"><img src="imagenes/tutoria2.jpg" alt="imagen" /></a>
<a href="tutoria3.php"><img src="imagenes/tutoria3.jpg" alt="imagen" /></a>

</center>

<center><a href="tutoria4.php"><img src="imagenes/tutoria4.jpg" alt="imagen" /></a>
	<a href="lecturaredaccion.php"><img src="imagenes/lecturayredaccion1.jpg" alt="imagen" /></a>
	<a href="lecturaredaccion2.php"><img src="imagenes/lecturayredaccion2.jpg" alt="imagen" /></a>
	

</center>
<center><a href="precalculo.php"><img src="imagenes/precalculo.jpg" alt="imagen" /></a>
	<a href="extraescolares.php"><img src="imagenes/extraescolares.jpg" alt="imagen" /></a>
	<a href="otras.php"><img src="imagenes/otroscreditos.jpg" alt="imagen" /></a>
</center>


<hr>



<center>
<a href="maestros.php">
Regresar
</a>
<center><a href="logout.php">Cerrar sesion</a></center>
</center>

</footer>
</BODY>
</html>
<?php
}
else{
	header("Location: index.html");
}
?>