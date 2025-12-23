<?php
$seconds = 0;
$running = true;
while ($running) {
    $seconds++;
    echo "Seconds: {$seconds}<br>";
    if ($seconds >= 13) { // Условный выход из цикла
        $running = false;
    }
}
?>
<!DOCTYPE html>
<html>
<body>
</body>
</html>
