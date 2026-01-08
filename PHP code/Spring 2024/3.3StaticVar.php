<!DOCTYPE html>
<html>
<body>
    <!--Normally, when a function is completed/executed, all of its 
    variables are deleted. However, sometimes we want a local variable 
    NOT to be deleted. We need it for a further job.
To do this, use the static keyword when you first declare the variable:-->

<?php
function keyword() {
  static $x = 1;
  echo $x;
  $x++;
}

keyword();
echo "<br>";
keyword();
echo "<br>";
keyword();
?> 

</body>
</html>