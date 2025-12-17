<?php
session_start();
include "db.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
$name=$_POST['name'];
//$email= $_POST['email'];
//$dob = $_POST['dob']; 
//$gender = $_POST['gender']; 
echo $name;
$query = "SELECT * FROM  user  WHERE name='$name' ";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 1) {
foreach ($result as $row){
echo "<p><strong>Name:</strong> ".$row['name']."</p>";
echo "<p><strong>email:</strong> ".$row['password']."</p>";
echo "<p><strong>dob:</strong> ".$row['dob']."</p>";
echo "<p><strong>gender:</strong> ".$row['gender']."</p>";
}
}
else
echo "invalid";

}?>
