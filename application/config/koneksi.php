<?php
$db_settings = require __DIR__ . '/db_settings.php';

$koneksi = mysqli_connect(
	$db_settings['hostname'],
	$db_settings['username'],
	$db_settings['password'],
	$db_settings['database'],
	(int) $db_settings['port']
);
?>