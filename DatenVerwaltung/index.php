<?php
// Datenbeispiel: Wissenschaftler, jeder hat Vorname, Nachname, Geburtsdatum
// Daten aus der DB holen
// Verbindung mit der DB erstellen
//Server-URL, DB-Nutzer, Passwort, DB-Name
$conn=new mysqli('localhost','root','','wissenschaftler');
// Leere Liste für die Daten vorbereiten
$daten=array();
// Query an die DB schicken und Stream bekommen
$result=$conn->query("SELECT * FROM `wissenschaftler`");
// Daten Zeile für Zeile aus dem Stream lesen
while($row=$result->fetch_object()) {
	// und in die vorbereitete Liste speichern
	$daten[]=$row;
}
// Stream wieder schließen
$result->free();
// DB-Verbindung schließen
// Macht man in PHP nicht, weil PHP es automatisch tut
//$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Datenverwaltung</title>
  <script>
  const daten=<?= /* PHP-Daten an JavaScript als JSON übergeben */ json_encode($daten) ?>;
  function datenAnzeigen() {
	  //TODO HTML-Table mit den Daten generieren und ins Dokument hinzufügen
  }
  </script>
</head>
<body onload="datenAnzeigen()">
<h1>Datenverwaltung</h1>
</body>
</html>