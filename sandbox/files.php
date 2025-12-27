<?php

require_once("db.php");

$sql = "SELECT name, size, type FROM upload";
$result = mysql_query($sql,$con);
print_r(mysql_fetch_array($result));

mysql_close($con);

?>