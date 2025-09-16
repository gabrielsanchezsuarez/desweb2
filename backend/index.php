<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Manejar preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/Student.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

try {
    // GET /api/students
    if ($method === 'GET' && $path === '/api/students') {
        echo json_encode(Student::all());

    // GET /api/students/{id}
    } elseif ($method === 'GET' && preg_match('#^/api/students/(\d+)$#', $path, $m)) {
        $stu = Student::find((int)$m[1]);
        if (!$stu) {
            http_response_code(404);
            echo json_encode(['error' => 'No encontrado']);
        } else {
            echo json_encode($stu);
        }

    // POST /api/students
    } elseif ($method === 'POST' && $path === '/api/students') {
        $input = json_decode(file_get_contents('php://input'), true);
        $created = Student::create($input['name'] ?? '', $input['grade'] ?? null);
        http_response_code(201);
        echo json_encode($created);

    // PUT /api/students/{id}
    } elseif ($method === 'PUT' && preg_match('#^/api/students/(\d+)$#', $path, $m)) {
        $id = (int)$m[1];
        $input = json_decode(file_get_contents('php://input'), true);
        $name = $input['name'] ?? '';
        $grade = isset($input['grade']) ? floatval($input['grade']) : null;

        $updated = Student::update($id, $name, $grade);
        if (!$updated) {
            http_response_code(404);
            echo json_encode(['error' => 'No encontrado']);
        } else {
            echo json_encode($updated);
        }

    // DELETE /api/students/{id}
    } elseif ($method === 'DELETE' && preg_match('#^/api/students/(\d+)$#', $path, $m)) {
        $id = (int)$m[1];
        $deleted = Student::delete($id);
        if (!$deleted) {
            http_response_code(404);
            echo json_encode(['error' => 'No encontrado']);
        } else {
            http_response_code(204);
        }

    // ✅ POST /api/contact (nuevo endpoint para formulario)
    } elseif ($method === 'POST' && $path === '/api/contact') {
        $input = json_decode(file_get_contents('php://input'), true);
        $nombre = trim($input['nombre'] ?? '');
        $correo = trim($input['correo'] ?? '');
        $mensaje = trim($input['mensaje'] ?? '');

        if ($nombre === '' || $correo === '' || $mensaje === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Todos los campos son obligatorios']);
            exit;
        }

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Formulario recibido correctamente',
            'data' => [
                'nombre' => $nombre,
                'correo' => $correo,
                'mensaje' => $mensaje
            ]
        ]);

    // Ruta no encontrada
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Ruta no encontrada']);
    }

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos inválidos', 'detail' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno', 'detail' => $e->getMessage()]);
}

