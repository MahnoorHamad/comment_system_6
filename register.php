<?php
header('Content-Type: application/json');
require_once 'db.php';
$input = json_decode(file_get_contents('php://input'), true);
if(empty($input['name']) || empty($input['email']) || empty($input['password'])){
    http_response_code(400);
    echo json_encode(["error"=>"name,email,password required"]);
    exit;
}
$password_hash = password_hash($input['password'], PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
$stmt->execute([$input['name'],$input['email'],$password_hash,'User']);
echo json_encode(["message"=>"User registered successfully"]);
