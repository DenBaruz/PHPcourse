<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $counter = $_POST['counter'];
    // $counter1 = $_POST['counter1'];
    if ($counter > 100) {
       for ($i = 1; $i <= $counter; $i++) {
        echo $i . "<br>";
}}      else if ($counter < 100) {
       for ($i = 100; $i >= $counter; $i--) {
        echo $i . "<br>";
}}       else if ($counter = 100){
        echo $i = "Hello" . "<br>";
}
}  
?>
<!DOCTYPE html>
<html>
<body>
    <form action="index.php" method="post">
        <label>Enter a number to count up to:</label><br>
        <input type="text" name="counter"><br>
        <input type="submit" value="Start">
    </form> 
</body>
</html>
