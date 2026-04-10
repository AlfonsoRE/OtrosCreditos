<?php
  $nombre = $_REQUEST['usuario'];
   $pass = $_REQUEST['pass'];

  $conexion = mysql_connect("localhost", "root", "1234") or die ("Error en Conexion");
  mysql_select_db("proyecto", $conexion) or die ("Error en Db");
  $estandar = mysql_query("SELECT * FROM usuario where login = '".$nombre."' and passnormal = '".$pass."'", $conexion);
  

 

  if ($row = mysql_fetch_object($estandar)){
       session_start();
      $_SESSION['login'] = $row->nombre;
       $_SESSION['nombre'] = $row->nombre;
       
if ($row-> passadmin == "maestro"){
 header("Location: maestros.php");

}else{
  header("Location: principal.php");
}
}else{

  header("Location: index.html");
}


?>