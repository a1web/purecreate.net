<?php 
function ae_whois($query, $server){

define('AE_WHOIS_TIMEOUT', 15); // connection timeout
global $ae_whois_errno, $ae_whois_errstr;

// connecting 
$f = fsockopen($server, 43, $ae_whois_errno, $ae_whois_errstr, AE_WHOIS_TIMEOUT);
if (!$f) 
return false; // connection failed 

// sending query
fwrite($f, $query."\r\n");

// receving response 
$response = '';
while (!feof($f))
$response .= fgets($f, 1024);

// closing connection 
fclose($f);

return $response;
}

?>

<form>
<input type="text" name="domain" value="<?php echo $_GET['domain'] ?>" />

<?php if(isset($_GET['whois_server'])){ ?>
<input type="text" name="whois_server" value="<?php echo $_GET['whois_server'] ?>" />
<?php } else { ?>
<input type="text" name="whois_server" value="whois.verisign-grs.com" />
<?php } ?>

<input type="submit" />
</form>


<?php

if(isset($_GET['domain']) && isset($_GET['whois_server'])){
echo "<pre>".ae_whois($_GET['domain'], $_GET['whois_server'])."</pre>";
}
?>
