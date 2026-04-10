<?php
@session_start();
if(isset($_SESSION['nombre'])){
?>
<?php
?>

<html>
<HEAD><TITLE>OPCIONES DE CONSULTA</TITLE></HEAD>

<BODY>
<link rel="StyleSheet" type="text/css" href="stilo.css" media="screen" title="Normal" />
 
<div id="encabezado">
 <h1 class="sitio_nombre">CONSULTA DE </h1>
 <h1 class="slogan">ALUMNOS</h1>
</div>

<div id="publicacion">
<center><h2 class="titulo">ACTIVIDADES DE CONSULTA:</h2></center>
</div>
<br>
<br>





<center>
<a href="tutoria1b.php"><img src="imagenes/tutoria1.jpg" alt="imagen" /></a>
<a href="tutoria2b.php"><img src="imagenes/tutoria2.jpg" alt="imagen" /></a>
<a href="tutoria3b.php"><img src="imagenes/tutoria3.jpg" alt="imagen" /></a>


</center>

<center>
    <a href="tutoria4b.php"><img src="imagenes/tutoria4.jpg" alt="imagen" /></a>
	<a href="lecturaredaccionb.php"><img src="imagenes/lecturayredaccion1.jpg" alt="imagen" /></a>
	<a href="lecturaredaccion2b.php"><img src="imagenes/lecturayredaccion2.jpg" alt="imagen" /></a>
	
</center>
<center><a href="precalculob.php"><img src="imagenes/precalculo.jpg" alt="imagen" /></a>
	<a href="extraescolaresb.php"><img src="imagenes/extraescolares.jpg" alt="imagen" /></a>
	<a href="otrasb.php"><img src="imagenes/otroscreditos.jpg" alt="imagen" /></a>
</center>


<hr>

<center>
<center>
<a href="maestros.php">
Regresar
</a>
<center><a href="logout.php">Cerrar sesion</a></center>
</center>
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