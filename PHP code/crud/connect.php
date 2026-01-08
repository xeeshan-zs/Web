<?php
//FIRST CREATE CONNECTION VARIABLE

$con=new mysqli('localhost','root','','crudoperations');

//CONDITION FOR CONNECTION

/* if($con){

   echo "Connection Successfull";
   }
else{
    die(mysqli_error($con));
}
*/
// IF YOU CONNECTED SUCCESSFULLY IT SHOWS YOU A MSG CONNECTION SUCCEESSFULL
// AFTER SUCCESSFULL CONNECTION WRITE THE CODE GIVEN BELOW
if(!$con){

    die(mysqli_error($con));
    }
//IF THE SCREEN BLANKS ITS MEAN YOU ARE SUCCESSFULLY CONNECTED
// NOW WE WILL CREATE A DATABASE AFTER COONECTED TO OUR DATABASE 
?>