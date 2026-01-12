<?php
$age = 17;
if ($age >= 18) {
    echo "you are an adult.";
} else {
    echo "you are a minor.";
}

$note = 14;
if ($note >= 16) {
    echo "Very good";
} elseif ($note >= 10) {
    echo "Passable";
} else {
    echo "Fail";
}


$jour = "Friday";
switch ($jour) {
    case "monday":
        echo "start of the week";
        break;
    case "friday":
        echo "Last day before the weekend";
        break;
    default:
        echo "Normal day";
}