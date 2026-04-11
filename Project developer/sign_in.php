<?php
$t=mysqli_connect("localhost","root","");
mysqli_select_db($t,"developer");
$a = $_POST["First"];
$b = $_POST["Last"];
$c = $_POST["email"];
$d = $_POST["password"];
$e = $_POST["date"];
$f = $_POST["phone"];
$g = $_POST["gender"];
$h = $_POST["field"];
$id = rand(1,99);
$q = "insert into credentials values('$a','$b','$c','$d','$e','$f','$g','$h','$id')";
mysqli_query($t,$q);
?>