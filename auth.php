<?php
require_once 'db.php';

function require_login() {
    $token = null;

    if(isset($_SERVER['HTTP_AUTHORIZATION'])){
        $token = str_replace("Bearer ", "", $_SERVER['HTTP_AUTHORIZATION']);
    } elseif(function_exists('apache_request_headers')){
        $headers = apache_request_headers();
        if(isset($headers['Authorization'])){
            $token = str_replace("Bearer ", "", $headers['Authorization']);
        }
    }

    if(!$token){
        http_response_code(401);
        echo json_encode(["error"=>"Unauthorized"]);
        exit;
    }

    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE api_token=?");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user){
        http_response_code(401);
        echo json_encode(["error"=>"Unauthorized"]);
        exit;
    }

    $GLOBALS['current_user'] = $user;
}

function can_edit_delete($comment_user_id){
    $role = $GLOBALS['current_user']['role'];
    $user_id = $GLOBALS['current_user']['id'];
    return $role === 'Admin' || $role === 'Editor' || $user_id === $comment_user_id;
}
