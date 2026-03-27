<?php
/*
 * Einstiegsdatei für allgemeine Studierenden-Angebote.
 * Konfiguriert Seitentitel und Anzeigeparameter, dann rendert das gemeinsame Template.
 */
$offersPageTitle = 'Angebote';
$offersHeading = 'Laptop-Pakete für Studierende';
$offersSubtitle = 'Passend zu deinem Studiengang konfiguriert';
$offersCategory = 'angebote';
$offersShowTargetGroup = true;
$offersFixedSpecsHeight = false;

require __DIR__ . '/includes/offers_page.php';
