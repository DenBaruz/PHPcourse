<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    if (empty($username)) {
        echo "Username is missing.";
    } else {
        echo "Hello {$username}";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <form action="index.php" method="post">
        <label>Username:</label><br>
        <input type="text" name="username"><br>
        <label>Password:</label><br>
        <input type="password" name="password"><br>
        <input type="submit" name = "login" value="Login">
    </form>
</body>
</html>
