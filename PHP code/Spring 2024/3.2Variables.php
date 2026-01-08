<!DOCTYPE html>
<html>
<body>
<p>The global keyword is used to access a 
    global variable from within a function.
To do this, use the global keyword before the variables 
(inside the function):</p>

<?php
$x = 10;
$y = 20;

function numl() {
  global $x, $y;
  $y = $x + $y;
} 

numl();  // run function
echo $y; // output the new value for variable $y
?>

</body>
</html>

