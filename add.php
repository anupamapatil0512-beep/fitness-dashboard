<?php
if(isset($_POST['date'])){

$xml = simplexml_load_file("data.xml");

$record = $xml->addChild("record");
$record->addChild("date", $_POST['date']);
$record->addChild("steps", $_POST['steps']);
$record->addChild("water", $_POST['water']);
$record->addChild("workout", $_POST['workout']);

$xml->asXML("data.xml");

echo "<h2>Saved Successfully!</h2>";
echo "<a href='index.html'>Back</a>";
}
?>