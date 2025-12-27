<?
  $email = $_REQUEST['txtEmail'] ;
  $subject = $_REQUEST['txtSubject'] ;
  $message = $_REQUEST['txtMessage'] ;

  mail("stan@purecreate.net", $subject, stripslashes($message), "From: $email\r\n");
  header( "Location: http://www.purecreate.net/thankyou.html" );
?>