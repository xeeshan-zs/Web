<!DOCTYPE html>
<html>
<body>
    <!--PHP Variables Scope
In PHP, variables can be declared anywhere in the script.
The scope of a variable is the part of the script where the 
variable can be referenced/used.
PHP has three different variable scopes:
local
global
static
Global and Local Scope 

A variable declared outside a function
has a GLOBAL SCOPE and can only be accessed outside a function:

Example-->

<?php
$x = 10; // global scope
 
function bscs() {
  // using x inside this function will generate an error
  echo "<p>Variable x inside function is:$x</p>";
} 
bscs();

echo "<p>Variable x outside function is: $x</p>";
?>

</body>
</html>
