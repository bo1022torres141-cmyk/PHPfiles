<?php include 'include.php'; ?>

<h2>If-Else sample</h2>
<?php
$HP = 70;
if ($HP >= 70) {
    echo "Ready to compete";
} elseif ($HP >= 30 && HP <= 70) {
    echo "Take your rests and precautions";
} else {
    echo "Not eligible to compete";
}
?>


