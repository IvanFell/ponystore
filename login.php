<?php
session_start();

// Configuración de conexión a PostgreSQL (usa los mismos datos de registro)
$host = "localhost";
$dbname = "ponystore";
$user = "postgres";
$password = "1234"; 
$port = "5432"; 

try {
    // Crear conexión con PDO a PostgreSQL
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = $_POST['usuario'];
        $contrasena = $_POST['contrasena'];

        // Buscar usuario
        // La consulta SQL es la misma que usábamos con MySQL.
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($contrasena, $user['contrasena'])) {
            // ✅ Login correcto → redirigir a ponystore.php
            $_SESSION['usuario'] = $user['usuario'];
            header("Location: ponystore.php");
            exit;
        } else {
            echo "❌ Usuario o contraseña incorrectos.";
        }
    }
} catch (PDOException $e) {
    echo "Error de conexión o de base de datos: " . $e->getMessage();
}
?>