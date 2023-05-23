<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_URI'] == '/api/getCurTime') {
    $currentTime = date('Y-m-d H:i:s');
    $response = ['time' => $currentTime];
    echo json_encode($response);
} else {
    http_response_code(404);
    $response = ['error' => 'Endpoint not found'];
    echo json_encode($response);
}