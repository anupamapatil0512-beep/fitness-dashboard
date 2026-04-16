<?php
$xml = simplexml_load_file("data.xml");

echo "<body style='background:#121212;color:white;text-align:center;'>";

echo "<h1>Fitness Records</h1>";

echo "<table border='1' cellpadding='10' align='center' style='background:#1e1e1e;color:white;'>";

echo "<tr>
<th>Date</th>
<th>Steps</th>
<th>Water</th>
<th>Workout</th>
</tr>";

foreach($xml->record as $r){
    echo "<tr>";
    echo "<td>".$r->date."</td>";
    echo "<td>".$r->steps."</td>";
    echo "<td>".$r->water."</td>";
    echo "<td>".$r->workout."</td>";
    echo "</tr>";
}

echo "</table>";

echo "<br><a href='index.html' style='color:gray;'>Back</a>";
?>