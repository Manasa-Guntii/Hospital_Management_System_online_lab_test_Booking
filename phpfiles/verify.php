<?php
session_start();
include("db.php");
if($_SERVER['REQUEST_METHOD']=="POST"){
$name=$_POST['name'];
$password=$_POST['password'];
$dob=$_POST['dob'];
$gender=$_POST['gender'];
echo $name;
if(!empty($name)){
$query="insert into user(name,password,dob,gender)values('$name','$password','$dob','$gender')";
mysqli_query($conn,$query);
echo header("Location:login.php");
}
else{
echo "invalid";
}
}
?>
