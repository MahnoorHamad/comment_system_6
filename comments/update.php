<?php
header('Content-Type: application/json');
require_once '../db.php';
require_once '../auth.php';
require_login();
$input = json_decode(file_get_contents('php://input'), true);
$commentId = $_GET['id'] ?? null;
if(!$commentId || empty($input['content'])){
    http_response_code(400);
    echo json_encode(["error"=>"id and content required"]);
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
$stmt = $pdo->prepare("UPDATE comments SET content=? WHERE id=?");
$stmt->execute([trim($input['content']), $commentId]);
echo json_encode(["message"=>"Comment updated successfully"]);
