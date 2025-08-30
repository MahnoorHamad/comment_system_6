<?php
header('Content-Type: application/json');
require_once '../db.php';
require_once '../auth.php';
require_login();
$input = json_decode(file_get_contents('php://input'), true);
$postId = $_GET['postId'] ?? null;
if(!$postId || empty($input['content']) || strlen(trim($input['content']))<3){
    http_response_code(400);
    echo json_encode(["error"=>"Post ID and valid content required"]);
    exit;
}
$stmt = $pdo->prepare("INSERT INTO comments (content, postId, userId) VALUES (?,?,?)");
$stmt->execute([trim($input['content']), $postId, $GLOBALS['current_user']['id']]);
echo json_encode(["message"=>"Comment created successfully"]);
