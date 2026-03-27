<?php
/*
 * Root-Entrypoint: Leitet immer auf das Dashboard.
 */
require_once __DIR__ . '/includes/bootstrap.php';

app_redirect('dashboard.php');
