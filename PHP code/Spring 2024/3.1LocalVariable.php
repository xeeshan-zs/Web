<!DOCTYPE html>
<html>
<body>
    <!--A variable declared within a function has a LOCAL SCOPE 
    and can only be accessed within that function:-->

<?php
function morning() {
  $x = 15; // local scope
  echo"<p>Variable x inside function is: $x</p>";
} 
morning();

// using x outside the function will generate an error
echo "<p>Variable x outside function is: $x</p>";
?>

</body>
</html>
