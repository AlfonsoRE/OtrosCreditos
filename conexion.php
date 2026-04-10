<?php
$cn=mysql_connect("localhost","root","1234")or die("Error en Conexion");
$db=mysql_select_db("proyecto")or die("Error en Db");
return($cn);
return($db);
?>