<?php
@session_start();
if(isset($_SESSION['login'])){
?>
<?php

include("conexion.php");

?>
<html>
<HEAD><TITLE>OTROS CREDITOS</TITLE></HEAD>

<BODY>
<link rel="StyleSheet" type="text/css" href="stilo.css" media="screen" title="Normal" />
 
<div id="encabezado">
 <h2 class="sitio_nombre">Otros Creditos</h2>
 <h3 class="slogan">Registro</h3>
</div>

<div id="publicacion">
<center><h2 class="titulo">Registro de Alumno:</h2></center>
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
	
		
		if($btn=="Agregar"){
		$nombre=$_POST["txtnombre"];
		$carrera=$_POST["txtcarrera"];
		$nocontrol=$_POST["txtnocontrol"];
		$modalidad=$_POST["txtmodalidad"];
                $campus=$_POST["txtcampus"];
		$semestre=$_POST["txtsemestre"];
                $maestro=$_POST["txtmaestro"];
                $periodo=$_POST["txtperiodo"];
                $nom_curso=$_POST["txtnom_curso"];
                $fecha=date('Y-m-d');
		$sql="insert into otroscreditos values ('$nombre','$carrera','$nocontrol','$modalidad','$campus','$semestre','$maestro','$periodo','$nom_curso','$fecha')";
		
		$cs=mysql_query($sql,$cn);
		
		if($nocontrol==""){
          echo "<script> alert('fallo de registro');</script>";
		}else{
			echo "<script> alert('Se inserto correctamente');</script>";
		}
		}
		
		
		
	}

?>
<form name="fe" action="" method="post">
<table align="center" border="1" width="40%" height="40%" bgcolor=white>
<tr>

<td><h1>Nombre</h1></td>
<td><input type="text" name="txtnombre"    value="<?php echo $var?>" /></td>
</tr>

<tr>
<td><h1>Carrera</h1></td>
<td><select class="cb_tipo form-control" id="txtcarrera" name="txtcarrera" value="<?php echo $var1?>">
								<option value=""></option>
								<option value="Ingenieria en Sistemas Computacionales.">Ingenier&iacutea en Sistemas Computacionales.</option>
								<option value="Licenciatura en Contaduria Publica.">Licenciatura en Contaduria P&uacuteblica.</option>
								<option value="Ingenieria Electronica.">Ingenier&iacutea Electr&oacutenica.</option>
								<option value="Ingenieria Industrial.">Ingenier&iacutea Industrial.</option>
								<option value="Ingenieria Mecanica.">Ingenier&iacutea Mec&aacutenica.</option>
								<option value="Ingenieria en Gestion Empresarial.">Ingenier&iacutea en Gesti&oacuten Empresarial.</option>
																		
							</select>  </td>
</tr>
<tr>
<td><h1>Numero de Control</h1></td>
<td><input type="text" name="txtnocontrol"  value="<?php echo $var2?>"/></td>
</tr>
<tr>
<td><h1>Modalidad</h1></td>
<td><select class="cb_tipo form-control" id="txtmodalidad" name="txtmodalidad" value="<?php echo $var3?>">
								<option value=""></option>
								<option value="ESCOLARIZADO">Escolarizado</option>
								<option value="Sabatino">Sabatino</option>
																		
							</select>  
</tr>
<tr>
<td><h1>Campus</h1></td>
<td><select class="cb_tipo form-control" id="txtcampus" name="txtcampus" value="<?php echo $var4?>">
								<option value=""></option>
								<option value="Alvarado">Alvarado</option>
								<option value="Medellin">Medellin</option>
								<option value="Tlaliscoyan">Tlaliscoyan</option>
								<option value="Lerdo">Lerdo</option>
																		
							</select>  
						</td>
</tr>

<tr>


<td><h1>Semestre</h1></td>
<td><select class="cb_tipo form-control" id="txtsemestre" name="txtsemestre" value="<?php echo $var5?>">
								<option value=""></option>
								<option value="1">1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5">5</option>
								<option value="6">6</option>
								<option value="7">7</option>
								<option value="8">8</option>
								<option value="9">9</option>
								<option value="10">10</option>
								<option value="11">11</option>
								<option value="12">12</option>
																		
							</select>  </td>
</tr>
<tr>



<td><h1>Maestro</h1></td>
<td><input type="text" name="txtmaestro"  value="<?php echo $var6?>"/></td>
</tr>
<tr>



<td><h1>Periodo</h1></td>
<td><input type="text" name="txtperiodo"  value="<?php echo $var7?>"/></td>
</tr>
<tr>



<td><h1>Nombre del curso</h1></td>
<td><input type="text" name="txtnom_curso"  value="<?php echo $var8?>"/></td>
</tr>
</table>

</center>
<br>
<br>


<center>
<input type="submit" name="btn1"value="Agregar" bgcolor=green/>
</center>

</form>
<hr>

<center>
<a href="opcionregistro.php">
Regresar
</a>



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