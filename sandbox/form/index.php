<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $site_name; ?> - Form</title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="keywords" content="<?php echo $site_keywords; ?>" />
<meta name="description" content="<?php echo $site_keywords; ?>" />
<meta name="author" content="<?php echo $site_author; ?>" />
<link rel="shortcut icon" href="http://www.a1webconsulting.com/favicon.ico" type="image/x-icon" />
<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
<script type="text/javascript" src="/assets/scripts/prototype.js"></script>
</head>
<body>
<div id="wrapper">
	<?php include "header.php" ?>
	<?php include "nav-top.php" ?>
	<div id="content">
		<h1>Send Mail</h1>
		<form action="/sendform.php" method="post">
			<input type="hidden" name="subject" value="Test Form" />
			<fieldset>
			<legend>Form</legend>
			<table>
				<tr>
					<td><label title="Your Name">Name:</label></td>
					<td><input type="text" maxlength="100" name="Name" />
				</tr>
					<tr>
					<td><label>Email:</label></td>
					<td><input type="text" maxlength="100" name="Email" />
				</tr>
				<tr>
					<td></td>
					<td><input type="submit" value="Submit" />
						<input type="reset" /></td>
				</tr>
			</table>
			</fieldset>
		</form>
		<hr />
		<h2>Form with File Attachment</h2>
		<form action="/sendform.php" method="post" enctype="multipart/form-data">
			<input type="hidden" name="subject" value="Test Form" />
			<fieldset>
			<legend>Form</legend>
			<table>
				<tr>
					<td><label title="Your Name">Name:</label></td>
					<td><input type="text" maxlength="100" name="Name" />
				</tr>
					<tr>
					<td><label>Email:</label></td>
					<td><input type="text" maxlength="100" name="Email" />
				</tr>				<tr>
					<td><label>Attachment:</label></td>
					<td><input type="file" name="Attachment" />
				</tr>
				<tr>
					<td></td>
					<td><input type="submit" value="Submit" />
						<input type="reset" /></td>
				</tr>
			</table>
			</fieldset>
		</form>
	</div>
	<br style="clear: both;" />
</div>
<?php include "footer.php" ?>
</div>
</body>
</html>
