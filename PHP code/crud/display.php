
<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD OPERATION </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!--THE DATA INSIDE THE DATABASE IT SHOULD DYNAMICALLY DISPLAY ON WEBSITE-->
   <div class="container">
    <!-- btn btn-primary is bootstrap classes this will aply style to buttun
    my-5 is used to give margin 
     for wrrapping the button the button THE ANCHOR TAG IS USED
    in which the name of the page is given where you want to link the button
-->
<button class="btn btn-primary my-5">
<a href="user.php" class="text-light">Add User</a> 
<!-- 
1: when you execute it the button will get blank 
for this text--light class is used 
2: when you clicked on ADD USER it will redirect you 
to the user.phppage where pour user can enter their details 
3: after that we will create a TABLE for your ease you can 
also copy that TABLE code from Bootstrap website-->

</button>
<table class="table">
  <thead>
    <tr>
      <th scope="col">Serial No</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">Pasword</th>
      <th scope="col">Operations</th>
    </tr>
  </thead>
  <tbody>
    <!-- the data given below will be shown to our website display-->
      
    <?php
    $sql="Select * from crud ";
    $result=mysqli_query($con,$sql);
    if($result){

       /* $row=mysqli_fetch_assoc($result);
        echo $row['name'];
        $row=mysqli_fetch_assoc($result);
        echo $row['name'];*/

        while($row=mysqli_fetch_assoc($result)){
            $Id=$row['Id'];
            $name=$row['name'];
            $email=$row['email'];
            $mobile=$row['mobile'];
            $password=$row['password'];
            echo '<tr>
            <th scope="row">'.$Id.'</th>
          <td>'.$name.'</td>
          <td>'.$email.'</td>
          <td>'.$mobile.'</td>
          <td>'.$password.'</td>
          <td>
          <button class="btn btn-primary"> <a href="update.php?
          updateid='.$Id.'" class="text-light">Update</a> </button>
          <button class="btn btn-danger">  <a href="delete.php?
          deleteid='.$Id.'" class="text-light">Delete</a> </button>
        </td>

          
        </tr>';

        }
     }

    ?>
    
  

 

</tbody>
</table>
</div> 

</body>
</html>