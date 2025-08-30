<?php
header('Content-Type: application/json');
require_once 'db.php';
$stmt = $pdo->query("SELECT * FROM posts");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($posts);
