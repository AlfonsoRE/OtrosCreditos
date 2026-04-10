<?php
   
$var="No esta registrado o verifique su numero de control";
$var1="No ha cursado";
$var2="No ha cursado";
$var3="No ha cursado";
$var4="No ha cursado";
$var5="No ha cursado";
$var6="No ha cursado";
$var7="No ha cursado";
$var8="No ha cursado";
$var9="No ha cursado";


   $pass = $_REQUEST['pass'];

  $conexion = mysql_connect("localhost", "root", "1234") or die ("Error en Conexion");
  mysql_select_db("proyecto", $conexion) or die ("Error en Db");
  $estandar = mysql_query("SELECT * FROM tutoriam1 where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
  	$var = $row->nombre;
   $var1="Acreditado";
   }

$estandar = mysql_query("SELECT * FROM tutoriam2 where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var2="Acreditado";
   }

   $estandar = mysql_query("SELECT * FROM tutoriam3 where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var3="Acreditado";
   }

   $estandar = mysql_query("SELECT * FROM tutoriam4 where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var4="Acreditado";
   }

   $estandar = mysql_query("SELECT * FROM lecturayredaccion1 where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var5="Acreditado";
   }

   $estandar = mysql_query("SELECT * FROM lecturayredaccion2 where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var6="Acreditado";
   }

   $estandar = mysql_query("SELECT * FROM precalculo where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var7="Acreditado";
   }

   $estandar = mysql_query("SELECT * FROM actividadextraescolares where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var8="Acreditado";
   }

   $estandar = mysql_query("SELECT * FROM otroscreditos where nocontrol = '".$pass."'", $conexion);

  if ($row =  mysql_fetch_object($estandar)){
   $var9="Acreditado";
   }
?>
<html>
<HEAD><TITLE>CONSULTA ALUMNO</TITLE></HEAD>

<BODY>
<link rel="StyleSheet" type="text/css" href="stilo.css" media="screen" title="Normal" />
 
<div id="encabezado">
 <h2 class="sitio_nombre">Consulta Alumno</h2>
 <h3 class="slogan">Consulta</h3>
</div>

<div id="publicacion">
<center><h2 class="titulo">Consulta de Alumnos:</h2></center>
</div>



<table align="center" border="1" width="40%" height="40%" bgcolor=white>
<tr>

<td><h1>Nombre</h1></td>
<td> <h2> <?php echo $var?></h2></td>
</tr>

<tr>
<td><h1>TUTORIA 1</h1></td>
<td> <h2> <?php echo $var1?></h2></td>
</tr>
<tr>
<td><h1>TUTORIA 2</h1></td>
<td> <h2> <?php echo $var2?></h2></td>
</tr>
<tr>
<td><h1>TUTORIA 3</h1></td>
<td> <h2> <?php echo $var3?></h2></td>
</tr>
<tr>
<td><h1>TUTORIA 4</h1></td>
<td> <h2> <?php echo $var4?></h2></td>
</tr>

<tr>



<td><h1>LECTURA Y REDACCON 1</h1></td>
<td> <h2> <?php echo $var5?></h2></td>
</tr>
<tr>



<td><h1>LECTURA Y REDACCION 2</h1></td>
<td> <h2> <?php echo $var6?></h2></td>
</tr>
<tr>



<td><h1>PRECALCULO</h1></td>
<td> <h2> <?php echo $var7?></h2></td>
</tr>

<td><h1>EXTRA ESCOLARES</h1></td>
<td> <h2> <?php echo $var8?></h2></td>
</tr>

<td><h1>OTROS CREDITOS</h1></td>
<td> <h2> <?php echo $var9?></h2></td>
</tr>

</table>

</center>
<hr>
</form>
<center>

<center><a href="logout.php">Cerrar sesion</a></center>

</center>
</footer>
</BODY>
</html>