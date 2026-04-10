<?php

  $nombre = $_REQUEST['usuario'];
   $pass = $_REQUEST['pass'];

  $conexion = mysql_connect("localhost", "root", "1234") or die ("Error en Conexion");
  mysql_select_db("proyecto", $conexion) or die ("Error en Db");
  $estandar = mysql_query("SELECT * FROM usuario where login = '".$nombre."' and passnormal = '".$pass."'", $conexion);

 

  if ($row = mysql_fetch_array($estandar)){

   header("Location: opcionregistro.php");

}else {

  echo "ERROR DE USUARIO O CONTRASEÑA" ;

}


?>