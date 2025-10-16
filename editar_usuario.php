<?php
session_start();

// --- PROTECCIÓN DE SESIÓN Y CONFIGURACIÓN ---
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit;
}

$host = "localhost";
$dbname = "ponystore";
$user = "postgres"; 
$password = "1234"; // ¡CAMBIA ESTO!
$port = "5432";

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $action = $_POST['action'] ?? '';

        // --- ACCIÓN DE AGREGAR (ADD) ---
        if ($action == 'add') {
            $usuario = $_POST['nuevo_usuario'];
            $contrasena = password_hash($_POST['nueva_contrasena'], PASSWORD_BCRYPT);

            $sql = "INSERT INTO usuarios (usuario, contrasena) VALUES (:usuario, :contrasena)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':contrasena', $contrasena);
            $stmt->execute();

        // --- ACCIÓN DE ELIMINAR (DELETE) ---
        } elseif ($action == 'delete') {
            $id = $_POST['id'];
            
            // Seguridad: No permitimos que el usuario actual se elimine a sí mismo accidentalmente.
            $current_user_id = $conn->query("SELECT id FROM usuarios WHERE usuario = '{$_SESSION['usuario']}' LIMIT 1")->fetchColumn();
            
            if ($id != $current_user_id) {
                $sql = "DELETE FROM usuarios WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
            } else {
                 // Puedes redirigir con un error si quieres
                 header("Location: ponystore.php?error=no_auto_delete");
                 exit;
            }

        // --- ACCIÓN DE EDITAR (UPDATE) ---
        } elseif ($action == 'update') {
            $id = $_POST['id'];
            $nuevo_usuario = $_POST['nuevo_usuario'];
            $nueva_contrasena = $_POST['nueva_contrasena'];

            $sql_parts = ["usuario = :nuevo_usuario"];
            $params = [':id' => $id, ':nuevo_usuario' => $nuevo_usuario];
            
            if (!empty($nueva_contrasena)) {
                $hashed_password = password_hash($nueva_contrasena, PASSWORD_BCRYPT);
                $sql_parts[] = "contrasena = :contrasena_hash";
                $params[':contrasena_hash'] = $hashed_password;
            }

            $sql = "UPDATE usuarios SET " . implode(", ", $sql_parts) . " WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
        }
    }

} catch (PDOException $e) {
    // Manejo de errores de base de datos
    header("Location: ponystore.php?error=" . urlencode("Error de base de datos: " . $e->getMessage()));
    exit;
}

// Redirigir siempre de vuelta a la vista principal después de la operación
header("Location: ponystore.php?success=action_complete");
exit;
?>