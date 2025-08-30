<?php
header('Content-Type: application/json');
require_once '../db.php';
require_once '../auth.php';
require_login();
$commentId = $_GET['id'] ?? null;
if(!$commentId){
    http_response_code(400);
    echo json_encode(["error"=>"id required"]);
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM comments WHERE id=?");
$stmt->execute([$commentId]);
$comment = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$comment){
    http_response_code(404);
    echo json_encode(["error"=>"Comment not found"]);
    exit;
}
if(!can_edit_delete($comment['userId'])){
    http_response_code(403);
    echo json_encode(["error"=>"Forbidden"]);
    exit;
}
$stmt = $pdo->prepare("DELETE FROM comments WHERE id=?");
$stmt->execute([$commentId]);
echo json_encode(["message"=>"Comment deleted successfully"]);
