<?php
$name = $_GET['name'];
$nachricht = $_GET['nachricht'];
echo "<p>Danke, $name! Deine Nachricht: $nachricht</p>";
file_put_contents('nachrichten.txt', "$name: $nachricht\n", FILE_APPEND);
// Übungsdatei, nie ins Internet stellen
