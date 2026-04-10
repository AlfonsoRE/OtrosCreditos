<?php

  $nombre = $_REQUEST['usuario'];
   $pass = $_REQUEST['pass'];

  $conexion = mysql_connect("localhost", "root", "1234") or die ("Error en Conexion");
  mysql_select_db("proyecto", $conexion) or die ("Error en Db");
  $estandar = mysql_query("SELECT * FROM tutoriam1 where nombre = '".$nombre."' and nocontrol = '".$pass."'", $conexion);

 

  if ($row = mysql_fetch_array($estandar)){
 session_start();
      $_SESSION['nombre'] = $row->nombre;
   header("Location: BUSQUEDAGENERAL.php");


}else {

  echo "ERROR DE USUARIO O CONTRASEÑA" ;

}


?>