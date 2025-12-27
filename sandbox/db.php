<?php
// Replace the variable values below
// with your specific database information.
$host = "internal-db.s18343.gridserver.com";
$user = "purecreate";
$pass = "clarity7";
$db   = "db18343_purecreate_test";

// This part sets up the connection to the 
// database (so you don't need to reopen the connection
// again on the same page).
$con = mysql_pconnect($host, $user, $pass);
if ( !$con )
{
echo "Error connecting to database.\n";
}

// Then you need to make sure the database you want
// is selected.
mysql_select_db($db);


//mysql_close($con);
?>