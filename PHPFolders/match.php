<?php include 'include.php'; ?>

<h2>Match Example</h2>
<?php
$massage = "Hard";
$message = match($massage) {
    "Soft" => "soft pressure",
    "Normal" => "Normal pressure",
    "Hard" => "Hard pressure",
    default => "Unknown mode",
};
echo $message;
?>
