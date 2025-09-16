<?php
function getPDO(): PDO {
  try {
    $pdo = new PDO('sqlite:'.__DIR__.'/data.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Crear tabla con status calculado
    $pdo->exec("CREATE TABLE IF NOT EXISTS students (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      grade REAL NOT NULL,
      status TEXT NOT NULL
    );");

    return $pdo;
  } catch (PDOException $e) {
    http_response_code(500);
    die(json_encode([
      'error' => 'DB connection failed',
      'detail' => $e->getMessage()
    ]));
  }
}
