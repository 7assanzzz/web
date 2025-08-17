
<?php


if(isset($_POST['submit']))
    {
    include "db.php";

$fname=mysqli_real_escape_string($conn,$_POST['fname']);
$lname=mysqli_real_escape_string($conn,$_POST['lname']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$error_feilds=array();
// $error_feilds=array('fnameError','lnameError','emailError');


if( !isset($_POST['fname'])  || empty($fname) )
{
$error_feilds[]='fname';
//  $error_feilds['fnameError']='Enter your first name';

}

if( !isset($_POST['lname'])  || empty($lname) )
{
$error_feilds[]='lname';
//  $error_feilds['lnameError']='Enter your last name';

}

if(!isset($_POST['email'])||!filter_var($email,FILTER_VALIDATE_EMAIL))
{
    $error_feilds[]='email';
//  $error_feilds['emailError']='Enter your email';


}

if(empty($error_feilds))
{
    $sql="insert into info(fname,lname,email) values('$fname','$lname','$email')";

    if(mysqli_query($conn,$sql))
    {
        header("location: index.php");
        exit;
    }

}
else{
echo "Error" . mysqli_errno($conn);
}

}


?>
