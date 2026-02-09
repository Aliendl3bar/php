<?php
$sentence = "Hello PHP";
echo "length : " . strlen($sentence) . "<br>";
echo "upper : " . strtoupper($sentence) . "<br>";
echo "lower : " . strtolower($sentence) . "<br>";
echo "position of PHP : " . strpos($sentence, "PHP") . "<br>";

$newSentence = str_replace("PHP", "World", $sentence);
echo "replace : " . $newSentence . "<br>";
$list = "HTML,CSS,JavaScript,PHP";
$techs = explode(",", $list);
echo "technology  : " . implode(" | ", $techs);
$text = "   hi   ";
echo "Text trimmed : '" . trim($text) . "'";