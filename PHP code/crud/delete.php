<?php
include 'connect.php';
// BY USING GET WE WILL ACCES THE VARIABLE, PARAMETERS

if(isset($_GET['deleteid'])){
    $Id=$_GET['deleteid'];


//DELETE QUERY

$sql= "delete from crud where id=$Id";

// now for execution the given below query is used

$result=mysqli_query($con,$sql);
if($result){
  
   // echo "DELETED SUCCESSFULLY";
   header('location:display.php');
}
else {
    die(mysqli_error($con));
}
}
?>