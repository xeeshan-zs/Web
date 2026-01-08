<!DOCTYPE html>
<html>
<body>
    <p> The PHP date() function is used to format a date and/or a time.

The PHP Date() Function
The PHP date() function formats a timestamp to a more 
readable date and time.

Syntax
date(format,timestamp)</p>

<?php
echo "Today is " . date("Y/m/d") . "<br>";
echo "Today is " . date("Y.m.d") . "<br>";
echo "Today is " . date("Y-m-d") . "<br>";
echo "Today is " . date("");
?>

</body>
</html>
