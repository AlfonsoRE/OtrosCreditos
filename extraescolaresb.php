<?php
@session_start();
if(isset($_SESSION['nombre'])){
?>
<?php

include("conexion.php");

?>
<html>
<HEAD><TITLE>Extra Escolares</TITLE></HEAD>

<BODY>
<link rel="StyleSheet" type="text/css" href="stilo.css" media="screen" title="Normal" />
 
<div id="encabezado">
 <h2 class="sitio_nombre">Extra Escolares</h2>
 <h3 class="slogan">Consulta</h3>
</div>
<div id="publicacion">
<center><h2 class="titulo">Consulta de Alumnos:</h2></center>
</div>



<?php
$var="";
$var1="";
$var2="";
$var3="";
$var4="";
$var5="";
$var6="";
$var7="";
$var8="";



if(isset($_POST["btn1"])){
	$btn=$_POST["btn1"];
	$bus=$_POST["txtbus"];
	if($btn=="Buscar"){
		
		$sql="select * from actividadextraescolares where nocontrol='$bus'";
		$cs=mysql_query($sql,$cn);
		while($resul=mysql_fetch_array($cs)){
			$var=$resul[0];
			$var1=$resul[1];
			$var2=$resul[2];
			$var3=$resul[3];
                        $var4=$resul[4];
                        $var5=$resul[5];
                        $var6=$resul[6];
                        $var7=$resul[7];
                         $var8=$resul[8];
		
			}
			
			
		}
		
		
		if($btn=="Actualizar"){
		$nombre=$_POST["txtnombre"];
		$carrera=$_POST["txtcarrera"];
		$nocontrol=$_POST["txtnocontrol"];
		$modalidad=$_POST["txtmodalidad"];
                $campus=$_POST["txtcampus"];
		$semestre=$_POST["txtsemestre"];
                $maestro=$_POST["txtmaestro"];
                $periodo=$_POST["txtperiodo"];
                $nomact=$_POST["txtnomact"];
		$sql="update actividadesextraescolares set tutoriam1_carrera='$carrera',tutoriam1_nocontrol='$nocontrol',tutoriam1_modalidad='$modalidad',tutoriam1_campus='$campus',
          tutoriam1_semestre='$semestre',tutoriam1_maestro='$maestro',tutoriam1_periodo='$periodo', where nombre='$nombre'";
		
		$cs=mysql_query($sql,$cn);
		echo "<script> alert('Se actualizo correctamente');</script>";
		}
		
		if($btn=="Eliminar"){
		$nom=$_POST["txtnom"];
			
		$sql="delete from actividadesextraescolares where nombre='$nombre'";
		
		$cs=mysql_query($sql,$cn);
		echo "<script> alert('Se elimnino correctamente');</script>";
		}
	}

?>
<center>
<h2>ESCRIBA EL NUMERO DE CONTROL DEL ALUMNO</h2>
</center>
<form name="fe" action="" method="post">
<center>
<table border="2" bgcolor="#4c90E8">
<tr>
<td><input type="submit" name="btn1"  value="Buscar"  /></td>
<td><input type="text" name="txtbus"/></td>

<td><input type="submit" name="btn1"  value="Buscar"  /></td>
</tr></table>
<br>
<br>


<table align="center" border="1" width="40%" height="40%" bgcolor=white>
<tr>

<td><h1>Nombre</h1></td>
<td><input type="text" name="txtnombre"    value="<?php echo $var?>" /></td>
</tr>

<tr>
<td><h1>Carrera</h1></td>
<td><input type="text"  name="txtcarrera"  value="<?php echo $var1?>"/></td>
</tr>
<tr>
<td><h1>Numero de Control</h1></td>
<td><input type="text" name="txtnocontrol"  value="<?php echo $var2?>"/></td>
</tr>
<tr>
<td><h1>Modalidad</h1></td>
<td><input type="text" name="txtmodalidad"  value="<?php echo $var3?>"/></td>
</tr>
<tr>
<td><h1>Campus</h1></td>
<td><input type="text"   name="txtcampus" value="<?php echo $var4?>"/></td>
</tr>

<tr>



<td><h1>Semestre</h1></td>
<td><input type="text" name="txtsemestre"  value="<?php echo $var5?>"/></td>
</tr>
<tr>



<td><h1>Maestro</h1></td>
<td><input type="text" name="txtmaestro"  value="<?php echo $var6?>"/></td>
</tr>
<tr>



<td><h1>Periodo</h1></td>
<td><input type="text" name="txtperiodo"  value="<?php echo $var7?>"/></td>
</tr>

<td><h1>Nombre de la Actividad</h1></td>
<td><input type="text" name="txtnomact"  value="<?php echo $var8?>"/></td>
</tr>


</table>

</center>
<hr>
</form>
<center>
<a href="opcionbusqueda.php">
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