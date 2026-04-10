
<?php
@session_start();
if(isset($_SESSION['login'])){
?>
<?php

include("conexion.php");

?>
<html>
<meta http-equiv="Content-type" content="text/html; charset=utf-8">
<HEAD><TITLE>Registro de Usuario</TITLE></HEAD>

<BODY>
<link rel="StyleSheet" type="text/css" href="stilo.css" media="screen" title="Normal" />
 
<div id="encabezado">
 <h2 class="sitio_nombre">REGISTRO DE USUARIO</h2>
 <h3 class="slogan">Registro</h3>
</div>

<div id="publicacion">
<center><h2 class="titulo">REGISTRO DE USUARIO:</h2></center>
</div>

<br>
<br>
<?php
$var="";
$var1="";
$var2="";
$var3="";






if(isset($_POST["btn1"])){
	$btn=$_POST["btn1"];
	$bus=$_POST["txtbus"];
	
		
		if($btn=="Agregar Usuario"){
        $nombre=$_POST["txtnombre"];
		$login=$_POST["txtlogin"];
		$passnormal=$_POST["txtpassnormal"];
		$materia=$_POST["txtmateria"];
        $fecha=date('Y-m-d');    

		$sql="insert into usuario values ('$nombre','$login','$passnormal','maestro','$materia','$fecha')";
		
		$cs=mysql_query($sql,$cn);
		if($login==""){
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
<td><h1>NOMBRE</h1></td>
<td><input type="text" name="txtnombre"  value="<?php echo $var?>"/></td>
</tr>

<tr>
<td><h1>USUARIO</h1></td>
<td><input type="text" name="txtlogin"    value="<?php echo $var1?>" /></td>
</tr>

<tr>
<td><h1>CONTRASEÑA</h1></td>
<td><input type="text" name="txtpassnormal"    value="<?php echo $var2?>" /></td>
</tr>




<tr>
<td><h1>MATERIA </h1></td>
<td><select class="cb_tipo form-control" id="txtmateria" name="txtmateria" value="<?php echo $var3?>">
								<option value=""></option>
								<option value="TUTORIA 1">TUTORIA 1</option>
								<option value="TUTORIA 2">TUTORIA 2</option>
								<option value="TUTORIA 3">TUTORIA 3</option>
								<option value="TUTORIA 4">TUTORIA 4</option>
								<option value="LECTURA Y REDACCION 1">LECTURA Y REDACCION 1</option>
								<option value="LECTURA Y REDACCION 2">LECTURA Y REDACCION 2</option>
								<option value="PRECALCULO">PRECALCULO</option>
								<option value="EXTRA ESCOLARES">EXTRA ESCOLARES</option>
								<option value="OTROS CREDITOS">OTROS CREDITOS</option>
								
																		
							</select>  
</tr>

</table>

</center>
<br>


<center>
<input type="submit" name="btn1"value="Agregar Usuario" bgcolor=green/>
</center>
<br>

<center><input type="submit" name="btn1" value="Listar Todos los  Usuario "/></center>
</form>
<br>


<hr>


<center>
<a href="principal.php">
Regresar
</a>


<center><a href="logout.php">Cerrar sesion</a></center>
<?php

if(isset($_POST["btn1"])){
	$btn=$_POST["btn1"];

	if($btn=="Listar Todos los  Usuario "){
		
		$sql="select * from usuario";
		$cs=mysql_query($sql,$cn);

		echo"<center>
<table border='3' >
<tr>
<td>Nombre</td>
<td>login</td>
<td>pass normal</td>
<td>estatus</td>
<td>materia</td>
<td>fecha</td>
</tr>";
		while($resul=mysql_fetch_array($cs)){
			$var=$resul[0];
			$var1=$resul[1];
			$var2=$resul[2];
			$var3=$resul[3];
			$var4=$resul[4];
                        $var5=$resul[5];
			echo "<tr>
<td>$var</td>
<td>$var1</td>
<td>$var2</td>
<td>$var3</td>
<td>$var4</td>
<td>$var5</td>
</tr>";
			}
			
			echo "</table>
</center>";
	}
	}
?>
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