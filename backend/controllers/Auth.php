<?php
// backend/controllers/Auth.php
header('Content-Type: application/json');
require __DIR__ . '/../db.php';
require __DIR__ . '/../jwt.php';
$config = require __DIR__ . '/../config.php';
$secret = $config['jwt_secret'];

$method = $_SERVER['REQUEST_METHOD'];
$path = $_GET['action'] ?? '';

if ($path === 'register' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) { http_response_code(400); echo json_encode(['error'=>'invalid json']); exit; }
    // basic validation
    $required = ['email','first_name','last_name','password','university_name','gender','year_joined'];
    foreach($required as $r) if(empty($data[$r])) { http_response_code(400); echo json_encode(['error'=>"$r required"]); exit; }
    global $pdo;
    // check email unique
    $stmt = $pdo->prepare('SELECT id FROM auth_user WHERE email=?');
    $stmt->execute([$data['email']]);
    if ($stmt->fetch()) { http_response_code(409); echo json_encode(['error'=>'email exists']); exit; }
    // insert user
    $pw_hash = password_hash($data['password'], PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('INSERT INTO auth_user (email, first_name, last_name, password) VALUES (?,?,?,?)');
    $stmt->execute([$data['email'],$data['first_name'],$data['last_name'],$pw_hash]);
    $user_id = $pdo->lastInsertId();
    // insert teacher row
    $stmt = $pdo->prepare('INSERT INTO teachers (user_id, university_name, gender, year_joined) VALUES (?,?,?,?)');
    $stmt->execute([$user_id, $data['university_name'], $data['gender'], $data['year_joined']]);
    $payload = ['sub'=>$user_id, 'email'=>$data['email'], 'iat'=>time()];
    $token = jwt_encode($payload, $secret);
    echo json_encode(['token'=>$token, 'user_id'=>$user_id]);
    exit;
}

if ($path === 'login' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) { http_response_code(400); echo json_encode(['error'=>'invalid json']); exit; }
    if (empty($data['email']) || empty($data['password'])) { http_response_code(400); echo json_encode(['error'=>'email/password required']); exit; }
    global $pdo;
    $stmt = $pdo->prepare('SELECT id,password,email FROM auth_user WHERE email=?');
    $stmt->execute([$data['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user || !password_verify($data['password'], $user['password'])) { http_response_code(401); echo json_encode(['error'=>'invalid credentials']); exit; }
    $payload = ['sub'=>$user['id'], 'email'=>$user['email'], 'iat'=>time()];
    $token = jwt_encode($payload, $secret);
    echo json_encode(['token'=>$token, 'user_id'=>$user['id']]);
    exit;
}

// protected endpoints: list users / teachers
if ($method === 'GET' && ($path === 'users' || $path === 'teachers')) {
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/Bearer\s+(.*)$/i', $auth, $m)) { http_response_code(401); echo json_encode(['error'=>'missing token']); exit; }
    $token = $m[1];
    $payload = jwt_decode($token, $secret);
    if (!$payload) { http_response_code(401); echo json_encode(['error'=>'invalid token']); exit; }
    global $pdo;
    if ($path === 'users') {
        $stmt = $pdo->query('SELECT id,email,first_name,last_name FROM auth_user');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($rows); exit;
    } else {
        $stmt = $pdo->query('SELECT t.id, t.user_id, t.university_name, t.gender, t.year_joined, u.email FROM teachers t JOIN auth_user u ON u.id=t.user_id');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($rows); exit;
    }
}

http_response_code(404);
echo json_encode(['error'=>'not found']);
