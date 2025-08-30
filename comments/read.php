<?php
header('Content-Type: application/json');
require_once '../db.php';
$postId = $_GET['postId'] ?? null;
if(!$postId){
    http_response_code(400);
    echo json_encode(["error"=>"postId required"]);
    exit;
}
$stmt = $pdo->prepare("SELECT c.*, u.name AS userName FROM comments c JOIN users u ON c.userId=u.id WHERE postId=?");
$stmt->execute([$postId]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($comments);
