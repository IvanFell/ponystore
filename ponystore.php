<?php
session_start();

// --- Lógica de PHP (Necesaria para que el HTML funcione) ---

// 1. PROTECCIÓN DE SESIÓN
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit;
}

// 2. CONFIGURACIÓN DE POSTGRESQL
$host = "localhost";
$dbname = "ponystore";
$user = "postgres"; 
$password = "1234"; 
$port = "5432";

$usuarios = [];
$error_msg = null;

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 3. OBTENER USUARIOS
    // Esta consulta llena la variable $usuarios que usa tu HTML
    $sql = "SELECT id, usuario FROM usuarios ORDER BY id";
    $stmt = $conn->query($sql);
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Si la conexión falla, se guarda el error para mostrarlo en el HTML ($error_msg)
    $error_msg = "Error al cargar los datos: " . $e->getMessage();
}

// --- Fin de la Lógica de PHP ---
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pony Store - Administración</title>
    <link rel="stylesheet" href="ponystore.css"> 
</head>
<body>
    <div class="container">
        <h1>Administración de Usuarios</h1>
        <p>Sesión actual: <?php echo htmlspecialchars($_SESSION['usuario']); ?> | <a href="logout.php">Cerrar Sesión</a></p>

        <?php 
        // Muestra el mensaje de error si la conexión a la BD falló
        if ($error_msg): ?>
            <p class="error"><?php echo $error_msg; ?></p>
        <?php endif; ?>

        <h2>Agregar Nuevo Usuario</h2>
        <form action="editar_usuario.php" method="POST" class="add-form">
            <input type="hidden" name="action" value="add">
            <input type="text" name="nuevo_usuario" placeholder="Nombre de Usuario" required>
            <input type="password" name="nueva_contrasena" placeholder="Contraseña" required>
            <button type="submit">Agregar Usuario</button>
        </form>

        <hr>

        <h2>Lista de Usuarios</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Editar / Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Inicia el bucle para dibujar las filas de la tabla
                if (!empty($usuarios)): ?>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <form action="editar_usuario.php" method="POST" class="edit-form">
                            <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                            
                            <td>
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
                                <input type="text" name="nuevo_usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required>
                                <input type="password" name="nueva_contrasena" placeholder="Nueva Contraseña (opcional)">
                            </td>
                            
                            <td>
                                <button type="submit" name="action" value="update" class="button-update">Editar</button>
                                
                                <button type="submit" name="action" value="delete" onclick="return confirm('¿Estás seguro de que quieres eliminar a este usuario?')" class="button-delete">Eliminar</button>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">No se encontraron usuarios registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <video width="400" height="400" controls><source src="video divertido.mp4"> </video>
    </div>
</body>
</html>