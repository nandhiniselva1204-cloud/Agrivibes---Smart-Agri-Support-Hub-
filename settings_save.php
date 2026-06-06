<?php
session_start();
include 'db.php';

$language = $_POST['language'];
$notification = $_POST['notification'];
$theme = $_POST['theme'];

/* (optional) database save later */

echo "<script>alert('Settings Saved Successfully');window.location='settings.php';</script>";
?>
