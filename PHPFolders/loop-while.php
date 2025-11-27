<?php include 'include.php'; ?>

<h2>While Loop Example</h2>
<?php
$lives = 3; 

while ($lives > 0) {
    echo "$lives lives left.<br>";
    $lives--; 
}

echo "Game Over!";
?>
