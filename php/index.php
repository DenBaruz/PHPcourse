<?php
$name = "Bro";
$age = 21;
$price = 4.99;
$is_online = false;
echo "Hello {$name}<br>";
echo "You are {$age} years old<br>";

$x = 10;
$y = 7;
$z = $x + $y;
echo "$z <br>"; // 12
$t = $x**21 % $y;
echo "$t <br>"; // 3
$counter = 0;
$counter++;
echo "$counter <br>"; // 1

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo "Username: {$username}<br>";
}

$number = -5.75;
echo abs($number); // 5.75
echo "<br>";
echo round($number); // -6
echo "<br>";
echo pow(2, 3); // 8
echo "<br>";
echo sqrt(16); // 4
echo "<br>";
echo rand(1, 100); // Случайное число от 1 до 100
echo "<br>";

?>
<!DOCTYPE html>
<html>
<body>
    <button>Order a pizza</button>
    <form action="index.php" method="post">
        <label>Username:</label><br>
        <input type="text" name="username"><br>
        <label>Password:</label><br>
        <input type="password" name="password"><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>
