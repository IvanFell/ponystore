<?php


// Configuración des conexión a PostgreSQL
$host = "localhost";
$dbname = "ponystore"; 
$user = "postgres";    
$password = "1234"; 
$port = "5432";     

try {
    // Crear conexión con PDO a PostgreSQL
    // El driver cambia de 'mysql' a 'pgsql'
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Procesar datos del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = $_POST['usuario'];
        $contrasena = password_hash($_POST['contrasena'], PASSWORD_BCRYPT); // Encriptar contraseña

        // Insertar usuario en la tabla. Las tablas en Postgres son sensibles a mayúsculas.
        // Asumiendo que tu tabla y columnas son 'usuarios', 'usuario', 'contrasena'.
        $sql = "INSERT INTO usuarios (usuario, contrasena) VALUES (:usuario, :contrasena)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':contrasena', $contrasena);

        if ($stmt->execute()) {
            // ✅ Registro correcto → redirigir al login
            header("Location: login.html");
            exit;
        } else {
            echo "❌ Error al registrar el usuario.";
        }
    }
} catch (PDOException $e) {
    echo "Error de conexión o de base de datos: " . $e->getMessage();
}
?>