<?php
// 1. Inicia la sesión para poder acceder a las variables de sesión
session_start();

// 2. Destruye o elimina todas las variables de sesión
$_SESSION = array();

// 3. Si se desea destruir completamente la sesión, también se debe eliminar la cookie de sesión.
// Nota: Esto destruirá la sesión, y no solo los datos de la sesión.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finalmente, destruye la sesión
session_destroy();

// 5. Redirige al usuario a la página de login
header("Location: login.html");
exit;
?>