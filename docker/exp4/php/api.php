<?php

function getDbConnection() {
    $host = 'mysql_svr';
    $db   = 'docker-test';
    $user = 'root';
    $pass = 'rootpass';
    $charset = 'utf8';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    try {
        $pdo = new PDO($dsn, $user, $pass);
        return $pdo;
    } catch (\PDOException $e) {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_URI'] == '/api/getCurTime') {
    $currentTime = date('Y-m-d H:i:s');
    $response = ['time' => $currentTime];
    echo json_encode($response);
} elseif ($_SERVER['REQUEST_URI'] == '/getDbData') {
    $pdo = getDbConnection();
    $query = "SELECT * FROM one_tbl"; 
    $stmt = $pdo->query($query);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($data);
} else {
    http_response_code(404);
    $response = ['error' => 'Endpoint not found'];
    echo json_encode($response);
}