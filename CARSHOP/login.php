<?php
// Si usas sesiones para mantener al usuario logueado, descomenta la siguiente línea:
// session_start();

require_once __DIR__ . '/../include/Database.php';
header('Content-Type: application/json');

$db = (new Database())->getConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    
    $action = $_GET['action'] ?? '';
    // Decodificar el JSON recibido
    $input = json_decode(file_get_contents('php://input'), true);

    // --- REGISTRO ---
    if ($action === 'register') {
        // Usamos trim() para limpiar espacios accidentales
        $nombre = isset($input['nombre']) ? trim($input['nombre']) : '';
        $email = isset($input['email']) ? trim($input['email']) : '';
        $password = isset($input['password']) ? trim($input['password']) : '';

        if (!$email || !$password || !$nombre) {
            http_response_code(400);
            echo json_encode(['error' => 'Faltan datos (nombre, email o password)']);
            exit;
        }

        // Verificar si existe
        $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            http_response_code(409); // Conflict
            echo json_encode(['error' => 'El usuario ya existe']);
            exit;
        }

        // Crear usuario
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)");
        
        try {
            $ok = $stmt->execute([$nombre, $email, $hash]);
            if ($ok) {
                echo json_encode(['success' => true, 'message' => 'Usuario registrado correctamente']);
            } else {
                throw new Exception("Error al ejecutar la consulta");
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno al crear usuario']);
        }
    }

    // --- LOGIN ---
    else if ($action === 'login') {
        $email = isset($input['email']) ? trim($input['email']) : '';
        $password = isset($input['password']) ? trim($input['password']) : '';
        
        if (!$email || !$password) { 
            http_response_code(400); 
            echo json_encode(['error' => 'Faltan datos']); 
            exit; 
        }

        $stmt = $db->prepare("SELECT id, password_hash, nombre, rol FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificación de contraseña
        if (!$user || !password_verify($password, $user['password_hash'])) {
            http_response_code(401); // Unauthorized
            echo json_encode(['error' => 'Credenciales inválidas']);
            exit;
        }

        // --- ÉXITO DEL LOGIN  ---
        
        // 1. Quitamos el hash de la contraseña por seguridad antes de enviarlo
        unset($user['password_hash']);

        // 2. (Opcional) Si usas sesiones de PHP:
        // $_SESSION['user_id'] = $user['id'];
        // $_SESSION['user_rol'] = $user['rol'];

        // 3. Devolvemos respuesta exitosa con los datos del usuario
        echo json_encode([
            'success' => true, 
            'message' => 'Login exitoso',
            'user' => $user // Enviamos id, nombre y rol al frontend
        ]);
    }
    
    // Acción no válida
    else {
        http_response_code(400);
        echo json_encode(['error' => 'Acción no válida o no especificada']);
    }

} else {
    // Método no permitido (si no es POST)
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
}
?>