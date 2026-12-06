<?php

include_once("models/UsuarioDAO.php");
include_once("models/Usuario.php");

class usuarioController
{
    // ---------------------------------------------------------------
    // Zona de administración de usuarios (solo administrador)
    // ---------------------------------------------------------------

    public function index()
    {
        Auth::requireAdmin();

        $usuarios = UsuarioDAO::getAll();
        $view = "views/usuarios/listado.php";
        include_once 'views/main.php';
    }

    public function show()
    {
        Auth::requireAdmin();

        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=usuario');
            exit;
        }

        $usuario = UsuarioDAO::getById((int) $_GET['id']);
        if ($usuario === null) {
            header('Location:?controller=usuario');
            exit;
        }

        $view = "views/usuarios/show.php";
        include_once 'views/main.php';
    }

    public function destroy()
    {
        Auth::requireAdmin();

        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=usuario');
            exit;
        }

        $id = (int) $_GET['id'];

        if ($id === Auth::id()) {
            Auth::flash('No puedes eliminar tu propio usuario.', 'error');
            header('Location:?controller=usuario');
            exit;
        }

        try {
            UsuarioDAO::destroy($id);
            Auth::flash('Usuario eliminado.', 'ok');
        } catch (mysqli_sql_exception $e) {
            // FK de pedidos: no se puede borrar un usuario que tiene pedidos
            Auth::flash('No se puede eliminar: el usuario tiene pedidos.', 'error');
        }

        header('Location:?controller=usuario');
        exit;
    }

    // ---------------------------------------------------------------
    // Registro
    // ---------------------------------------------------------------

    /** Muestra el formulario de registro. */
    public function create()
    {
        if (Auth::check()) {
            header('Location:?controller=home');
            exit;
        }

        $errores = [];
        $old = [];
        $view = "views/usuarios/create.php";
        include_once 'views/main.php';
    }

    /** Valida los datos, hashea la contraseña y crea el usuario. */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location:?controller=usuario&action=create');
            exit;
        }

        // La contraseña NO se recorta con trim(): los espacios forman parte de ella
        $old = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'fecha_nacimiento' => trim($_POST['fecha_nacimiento'] ?? ''),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $password2 = (string) ($_POST['password2'] ?? '');

        $errores = $this->validarRegistro($old, $password, $password2);

        // Email repetido (comprobación amistosa; la BD tiene además un índice UNIQUE)
        if (!isset($errores['email']) && UsuarioDAO::emailExiste($old['email'])) {
            $errores['email'] = 'Ya existe una cuenta con ese email.';
        }

        if (empty($errores)) {
            // El rol NUNCA se lee del formulario: todo registro público es "usuario"
            $usuario = new Usuario(
                $old['nombre'],
                $old['email'],
                password_hash($password, PASSWORD_DEFAULT),
                $old['telefono'],
                $old['direccion'],
                $old['fecha_nacimiento'],
                'usuario'
            );

            try {
                UsuarioDAO::store($usuario);
                Auth::flash('Cuenta creada correctamente. Ya puedes iniciar sesión.', 'ok');
                header('Location:?controller=usuario&action=login');
                exit;
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() == 1062) {
                    // Dos registros simultáneos con el mismo email: gana el índice UNIQUE
                    $errores['email'] = 'Ya existe una cuenta con ese email.';
                } else {
                    throw $e;
                }
            }
        }

        $view = "views/usuarios/create.php";
        include_once 'views/main.php';
    }

    /** Solo se comprueba lo imprescindible: campos rellenos, email, fecha y contraseñas iguales. */
    private function validarRegistro(array $d, $password, $password2)
    {
        $errores = [];

        if ($d['nombre'] === '') {
            $errores['nombre'] = 'El nombre es obligatorio.';
        }

        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'Introduce un email válido.';
        }

        if ($password === '') {
            $errores['password'] = 'La contraseña es obligatoria.';
        } elseif ($password !== $password2) {
            $errores['password2'] = 'Las contraseñas no coinciden.';
        }

        if ($d['telefono'] === '') {
            $errores['telefono'] = 'El teléfono es obligatorio.';
        }

        if ($d['direccion'] === '') {
            $errores['direccion'] = 'La dirección es obligatoria.';
        }

        $fecha = DateTime::createFromFormat('Y-m-d', $d['fecha_nacimiento']);
        if (!$fecha || $fecha->format('Y-m-d') !== $d['fecha_nacimiento']) {
            $errores['fecha_nacimiento'] = 'Introduce una fecha de nacimiento válida.';
        }

        return $errores;
    }

    // ---------------------------------------------------------------
    // Login / logout
    // ---------------------------------------------------------------

    public function login()
    {
        if (Auth::check()) {
            header('Location:?controller=home');
            exit;
        }

        $error = '';
        $email = '';
        $view = "views/usuarios/login.php";
        include_once 'views/main.php';
    }

    /** Comprueba las credenciales con password_verify() y abre la sesión. */
    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location:?controller=usuario&action=login');
            exit;
        }

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $usuario = ($email !== '' && $password !== '') ? UsuarioDAO::login($email, $password) : null;

        if ($usuario === null) {
            // Mensaje genérico: no se revela si el email existe o no
            $error = 'Email o contraseña incorrectos.';
            http_response_code(401);
            $view = "views/usuarios/login.php";
            include_once 'views/main.php';
            return;
        }

        Auth::login($usuario);

        // Volver a donde estaba (p. ej. al carrito si venía de "finalizar compra")
        $volver = $_SESSION['volver_a'] ?? '';
        unset($_SESSION['volver_a']);
        if ($volver !== '' && preg_match('/^controller=[a-zA-Z]+(&action=[a-zA-Z]+)?(&[a-zA-Z_]+=[a-zA-Z0-9_]+)*$/', $volver)) {
            header('Location:?' . $volver);
        } else {
            header('Location:?controller=home');
        }
        exit;
    }

    public function logout()
    {
        Auth::logout();

        // La sesión se ha destruido: para el mensaje se abre una nueva, ya vacía
        session_start();
        Auth::flash('Has cerrado sesión.', 'ok');

        header('Location:?controller=home');
        exit;
    }
}