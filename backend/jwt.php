<?php
// backend/jwt.php - very small JWT helper (HS256). For production use a library.
function base64url_encode($data){
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}
function base64url_decode($data){
    $pad = 4 - (strlen($data) % 4);
    if ($pad < 4) $data .= str_repeat('=', $pad);
    return base64_decode(strtr($data, '-_', '+/'));
}
function jwt_encode($payload, $secret){
    $header = ['alg'=>'HS256','typ'=>'JWT'];
    $segments = [];
    $segments[] = base64url_encode(json_encode($header));
    $segments[] = base64url_encode(json_encode($payload));
    $signing_input = implode('.', $segments);
    $signature = hash_hmac('sha256', $signing_input, $secret, true);
    $segments[] = base64url_encode($signature);
    return implode('.', $segments);
}
function jwt_decode($token, $secret){
    $parts = explode('.', $token);
    if(count($parts)!=3) return false;
    list($h64,$p64,$sig64) = $parts;
    $header = json_decode(base64url_decode($h64), true);
    $payload = json_decode(base64url_decode($p64), true);
    $signature = base64url_decode($sig64);
    $valid_sig = hash_hmac('sha256', $h64.'.'.$p64, $secret, true);
    if (!hash_equals($valid_sig, $signature)) return false;
    return $payload;
}
