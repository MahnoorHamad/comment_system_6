<?php
header('Content-Type: application/json');
require_once 'db.php';
$input = json_decode(file_get_contents('php://input'), true);
if(empty($input['email']) || empty($input['password'])){
    http_response_code(400);
    echo json_encode(["error"=>"email and password required"]);
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$input['email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$user || !password_verify($input['password'],$user['password'])){
    http_response_code(401);
    echo json_encode(["error"=>"invalid credentials"]);
    exit;
}
$token = bin2hex(random_bytes(16));
$stmt = $pdo->prepare("UPDATE users SET api_token=? WHERE id=?");
$stmt->execute([$token, $user['id']]);
echo json_encode([
    "message"=>"Login successful",
    "token"=>$token,
    "user"=>[
        "id"=>$user['id'],
        "name"=>$user['name'],
        "email"=>$user['email'],
        "role"=>$user['role']
    ]
]);
