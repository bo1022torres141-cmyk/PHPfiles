<?php include 'include.php'; ?>

<h2>Switch Example</h2>
<?php
$consoles = "Playstation";
switch ($consoles) {
    case "Playstation":
        echo "Enjoy Playstation exclusives!";
        break;
    case "Nintendo switch":
        echo "Enjoy Switch exclusives!";
        break;
    default:
        echo "Unknown console, Please try again";
}
?>
