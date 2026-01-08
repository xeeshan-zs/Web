<?php
include 'connect.php'; //check through condition
if(isset($_POST['submit'])){ //FOR STORING DATA IN DATABASE
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

//INSERTING VALUES IN DATABASE
$sql="insert into crud (name,email,mobile,password)
values('$name', '$email', '$mobile', '$password')";

//FOR EXECUTION ANOTHER VARIABLE IS CREATED

$result=mysqli_query($con,$sql); // this will allow to execute querry
if($result){
    //echo "Data insertd successfully";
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
    placeholder="Enter your name" name="name" autocomplete="off">
  </div>

  <div class="form-group">
    <label>Email</label>
    <input type="email" class="form-control"  
    placeholder="Enter your email" name="email" autocomplete="off">
  </div>
  

  <div class="form-group">
    <label>Mobile</label>
    <input type="text" class="form-control"  
    placeholder="Enter your mobile number" name="mobile" autocomplete="off">
  </div>

  <div class="form-group">
    <label>Password</label>
    <input type="text" class="form-control"  
    placeholder="Enter your password" name="password" autocomplete="off">
  </div>


  <button type="submit"
   class="btn btn-primary" name="submit">Submit</button>
</form>




</div>
</body>
</html>
