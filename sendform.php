<?php 
	// Universal Send Form via Email 
	// Date: 20080915
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";

	// Parse server variables
	//foreach($_SERVER as $key => $value) { echo "$key: $value<br />"; } 
	//die;

	// Future: reject foreign posts
	/* 
	if($_SERVER['HTTP_REFERER'] != $site_domain){	
		echo "Bad Request";
		die();
	}
	
	//$success_url
	//$failure_url
	*/
	
	$email_subject = "";
	$email_headers = "";
	$email_message = "";
	
	//This section handles known form variables
	foreach($_POST as $key => $value) {
		switch (strtolower($key)) {
			case "subject":
				$email_subject = htmlentities(trim($value), ENT_NOQUOTES);
				break;
			case "email":
				$email_headers .= "From: ".htmlentities(trim($value), ENT_NOQUOTES)."\r\n";
				break;
			case "carboncopy":
				$email_headers .= "Cc: ".htmlentities(trim($_POST['email']), ENT_NOQUOTES)."\r\n";
				break;
			default:
				$email_message .=  "$key: ".htmlentities(trim($value), ENT_NOQUOTES)."\r\n";
		}
	}
	
	//echo $email_message;
	
		if(sizeof($_FILES) > 0){
		// generate a random string to be used as the boundary marker

		$mime_boundary = "==Multipart_Boundary_x".md5(time())."x";

		$email_headers .= "MIME-Version: 1.0\r\n" .
			"Content-Type: multipart/mixed;\r\n" .
			" boundary=\"{$mime_boundary}\"";
		
		$email_message = "This is a multi-part message in MIME format.\n\n" .
        	"--{$mime_boundary}\n" .
        	"Content-Type: text/plain; charset=\"iso-8859-1\"\n" .
         	"Content-Transfer-Encoding: 7bit\n\n" .
 			$email_message . "\n\n";
		 
		foreach ($_FILES as $_key => $_value){
			//echo $_FILES[$_key]['name'] . " is in " . $_FILES[$_key]['type'] . " format<br />";
			
			if (is_uploaded_file($_FILES[$_key]['tmp_name'])) { //Do we have a file uploaded?
				$fp = fopen($_FILES[$_key]['tmp_name'], "rb"); //Open it
				$data = fread($fp, filesize($_FILES[$_key]['tmp_name'])); //Read it
				$data = chunk_split(base64_encode($data)); //Chunk it up and encode it as base64 so it can emailed
				fclose($fp);
				
				$email_message .= "--{$mime_boundary}\n" .
					"Content-Type: {$_FILES[$_key]['type']};\n" .
					//"Content-Type: {application/octet-stream};\n" .
					" name=\"{$_FILES[$_key]['name']}\"\n" .
					//"Content-Disposition: attachment;\n" .
					//" filename=\"{$fileatt_name}\"\n" .
					"Content-Transfer-Encoding: base64\n\n" .
					$data . "\n\n" .
					"--{$mime_boundary}--\n";
				
			}
			/*
			// multipart message encoding (file attachment included)
									
				$data = fread($file,filesize($fileatt)); 
				fclose($file); 
				
			
				$email_message .= "Content-Type: {$fileatt_type};\n" .
				"name=\"{$fileatt_name}\"\n" . 
				//"Content-Disposition: attachment;\n" . 
				//" filename=\"{$fileatt_name}\"\n" . 
				"Content-Transfer-Encoding: base64\n\n" . 
				$data . "\n\n" . 
				"--{$mime_boundary}--\n";	
				
			}
		//} else {
			// text message encoding
		*/ 
		}
	}
	


	// Debug
	/*
	echo "site_emailaddress: $site_emailaddress<br />";
	echo "email_subject: $email_subject<br />";
	echo "email_message: $email_message<br />";
	echo "email_headers: $email_headers<br />";
	echo "# of attachments: ".sizeof($_FILES) ."<br />";
	//die();
	*/
	
	//$result = mail($site_emailaddress, $email_subject, $email_message);
	$result = mail($site_emailaddress, $email_subject, $email_message, $email_headers);

	if($result){
		if($redirect_url){
			//header redirect_url	//redirect to page
			echo "Redirect to url";
		} else {
			echo "Message Sent Successfully.";	//show success message
		}
	}
	else {
		echo "An error occurred while sending your message.";	//show error message
	}

	//cleanup vars
	unset($email_subject);
	unset($email_headers);
	unset($email_message);
	unset($data);
	unset($mime_boundary);
?>