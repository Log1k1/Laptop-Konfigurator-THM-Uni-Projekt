<?php
/*
 * Beendet die aktuelle Benutzersitzung und leitet zur Startseite weiter.
 */
session_start();
session_destroy();
header('Location: index.php');
exit;
?>
