<?php
include 'connect.php'; //check through condition
$Id=$_GET['updateid'];
$sql="Select * from crud where id=$Id";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['name'];
$email=$row['email'];
$mobile=$row['mobile'];
$password=$row['password'];

if(isset($_POST['submit'])){ //FOR STORING DATA IN DATABASE
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

//UPDATION OF  VALUES IN DATABASE
$sql="update crud set id=$Id,name='$name',email='$email',
mobile='$mobile',password='$password' where id=$Id"; 
//FOR EXECUTION ANOTHER VARIABLE IS CREATED

$result=mysqli_query($con,$sql); // this will allow to execute querry
if($result){
    //echo "Data updated successfully";
    header('location:display.php');
}else {
    die(mysqli_error($con));

}
}

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crud Operations </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
  </head>
  <body>

  <div class="container my-5">
  <form method="post">

    <div class="form-group">
    <label>Name</label>
    <input type="text" class="form-control"  
    placeholder="Enter your name" name="name" autocomplete="off" value=<?php
    echo $name;?>>
  </div>

  <div class="form-group">
    <label>Email</label>
    <input type="email" class="form-control"  
    placeholder="Enter your email" name="email" autocomplete="off"value=<?php
    echo $email;?>>
  </div>
  

  <div class="form-group">
    <label>Mobile</label>
    <input type="text" class="form-control"  
    placeholder="Enter your mobile number" name="mobile" autocomplete="off" value=<?php
    echo $mobile;?>>
  </div>

  <div class="form-group">
    <label>Password</label>
    <input type="text" class="form-control"  
    placeholder="Enter your password" name="password" autocomplete="off" value=<?php
    echo $password;?>>
  </div>



  




  <button type="submit"
   class="btn btn-primary" name="submit">Update</button>
</form>




</div>
</body>
</html>
