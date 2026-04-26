<?php
require_once "../config/database.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM software_dev_applications WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
?>
