<?php
$come=mysqli_connect("localhost","root","");
mysqli_select_db($come,"developer");
$a = $_POST["name"];
$b = $_POST["email"];
$c = $_POST["password"];

$r="select * from credentials where Email='$b' and Password='$c'";


$ret=mysqli_query($come,$r);
$count=mysqli_num_rows($ret);
if($count>0)
    {

    echo "Account exists! You are verified!";

    }
    else{

    echo "Account does not exists! You are not verified!";
    
    }
?>
