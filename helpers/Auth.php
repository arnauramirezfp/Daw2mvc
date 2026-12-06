<?php

/**
 * Gestión de la sesión del usuario (autenticación y permisos).
 * Todo el acceso a $_SESSION de usuario pasa por aquí.
 *
 * En la sesión solo se guardan los datos necesarios; NUNCA el hash de la contraseña.
 */
class Auth
{
    private const KEY = 'usuario';

    /** Guarda al usuario en sesión tras un login correcto. */
    public static function login(Usuario $usuario)
    {
        // Evita la fijación de sesión: nuevo id de sesión al autenticarse
        session_regenerate_id(true);

        $_SESSION[self::KEY] = [
            'id' => (int) $usuario->getId(),
            'nombre' => $usuario->getNombre(),
            'email' => $usuario->getEmail(),
            'rol' => $usuario->getRol(),
        ];
    }

    /** Cierra la sesión y la destruye por completo (datos + cookie). */
    public static function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $p['path'],
                'domain' => $p['domain'],
                'secure' => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'] ?: 'Lax',
            ]);
        }

        session_destroy();
    }

    public static function check()
    {
        return isset($_SESSION[self::KEY]['id']);
    }

    public static function user()
    {
        return self::check() ? $_SESSION[self::KEY] : null;
    }

    public static function id()
    {
        return self::check() ? (int) $_SESSION[self::KEY]['id'] : null;
    }

    public static function isAdmin()
    {
        return self::check() && $_SESSION[self::KEY]['rol'] === 'admin';
    }

    /** Exige sesión iniciada; si no, manda al login y recuerda a dónde volver. */
    public static function requireLogin($mensaje = 'Debes iniciar sesión para continuar.', $volverA = null)
    {
        if (!self::check()) {
            self::flash($mensaje, 'error');
            // Tras el login se vuelve a la página pedida (solo si era GET; un POST no se puede repetir)
            if ($volverA === null) {
                $volverA = ($_SERVER['REQUEST_METHOD'] === 'GET') ? ($_SERVER['QUERY_STRING'] ?? '') : '';
            }
            $_SESSION['volver_a'] = $volverA;
            header('Location:?controller=usuario&action=login');
            exit;
        }
    }

    /** Exige rol administrador. */
    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            showError(403, 'No tienes permisos para acceder a esta página.');
        }
    }

    /** Mensajes de un solo uso (se muestran en la siguiente página y desaparecen). */
    public static function flash($mensaje, $tipo = 'info')
    {
        $_SESSION['flash'][] = ['mensaje' => $mensaje, 'tipo' => $tipo];
    }

    public static function pullFlash()
    {
        $mensajes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $mensajes;
    }
}