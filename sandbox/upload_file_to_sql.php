<?php

require_once("db.php");

if($_FILES['file']['size'] > 0)
{
$fileName = $_FILES['file']['name'];
$tmpName = $_FILES['file']['tmp_name'];
$fileSize = $_FILES['file']['size'];
$fileType = $_FILES['file']['type'];

$fp = fopen($tmpName, 'r');
$content = fread($fp, filesize($tmpName));
$content = addslashes($content);
fclose($fp);

$sql = "INSERT INTO upload (name, size, type, content ) ".
"VALUES ('$fileName', '$fileSize', '$fileType', '$content')";

if (mysql_query($sql,$con))
  {
  echo "file uploaded to table";
  }
else
  {
  echo "Error uploading file to table: " . mysql_error();
  }
}
else
{
	echo "nothing to post";
}
mysql_close($con);

?>