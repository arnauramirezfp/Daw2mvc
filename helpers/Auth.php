<?php

class Auth
{
    private const KEY = 'usuario';

    public function login(Usuario $usuario)
    {
        session_regenerate_id(true);

        $_SESSION[self::KEY] = [
            'id' => (int) $usuario->getId(),
            'nombre' => $usuario->getNombre(),
            'email' => $usuario->getEmail(),
            'rol' => $usuario->getRol(),
        ];
    }

    public function logout()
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

    public function check()
    {
        return isset($_SESSION[self::KEY]['id']);
    }

    public function user()
    {
        return self::check() ? $_SESSION[self::KEY] : null;
    }

    public function id()
    {
        return self::check() ? (int) $_SESSION[self::KEY]['id'] : null;
    }

    public function isAdmin()
    {
        return self::check() && $_SESSION[self::KEY]['rol'] === 'admin';
    }

    public function requireLogin($mensaje = 'Debes iniciar sesión para continuar.', $volverA = null)
    {
        if (!self::check()) {
            self::flash($mensaje, 'error');
            if ($volverA === null) {
                $volverA = ($_SERVER['REQUEST_METHOD'] === 'GET') ? ($_SERVER['QUERY_STRING'] ?? '') : '';
            }
            $_SESSION['volver_a'] = $volverA;
            header('Location:?controller=usuario&action=login');
            exit;
        }
    }

    public function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            showError(403, 'No tienes permisos para acceder a esta página.');
        }
    }

    public function flash($mensaje, $tipo = 'info')
    {
        $_SESSION['flash'][] = ['mensaje' => $mensaje, 'tipo' => $tipo];
    }

    public function pullFlash()
    {
        $mensajes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $mensajes;
    }
}