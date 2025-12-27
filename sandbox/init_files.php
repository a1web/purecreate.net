<?php

require_once("db.php");

$fh = file("files.sql");
$sql = implode(" ",$fh);
//$file = fopen("files.sql","r");
//print_r($file);
print_r($sql);

//die();

if (mysql_query($sql,$con))
  {
  echo "file table created";
  }
else
  {
  echo "Error creating file table: " . mysql_error();
  }
  

mysql_close($con);

?>