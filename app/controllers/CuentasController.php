<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Mailer.php';

/** RF-01 y RF-02: registro, inicio de sesión, perfil y recuperación. */
final class CuentasController
{
    public static function registroForm(): void
    {
        View::render('registro', [], 'Crear cuenta');
    }

    public static function registrar(): void
    {
        requerirPost();
        validarCsrf();

        $nombre = Validator::texto($_POST['nombre'] ?? '', 2, 100);
        $correo = Validator::correo($_POST['correo'] ?? '');
        $clave = (string) ($_POST['clave'] ?? '');
        $confirmacion = (string) ($_POST['confirmacion'] ?? '');

        guardarOld(['nombre' => (string) ($_POST['nombre'] ?? ''), 'correo' => (string) ($_POST['correo'] ?? '')]);

        if ($nombre === null || $correo === null) {
            flash('error', 'Revisa tu nombre y correo electrónico.');
            redirect('registro');
        }
        if (mb_strlen($clave) < 8 || $clave !== $confirmacion) {
            flash('error', 'La contraseña debe tener al menos 8 caracteres y coincidir con la confirmación.');
            redirect('registro');
        }
        if (Database::uno('SELECT id FROM usuarios WHERE correo = ?', [$correo])) {
            flash('error', 'Ese correo ya está registrado. Inicia sesión o usa otro correo.');
            redirect('registro');
        }

        Database::ejecutar(
            'INSERT INTO usuarios (rol_id, nombre, correo, contrasena_hash, activo) VALUES (?, ?, ?, ?, 1)',
            [1, $nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]
        );

        limpiarOld();
        Auth::iniciarSesion((int) Database::obtenerConexion()->lastInsertId());
        flash('exito', '¡Bienvenido a SportVibes! Tu cuenta está lista.');
        redirect('');
    }

    public static function loginForm(): void
    {
        View::render('login', [], 'Iniciar sesión');
    }

    public static function login(): void
    {
        requerirPost();
        validarCsrf();

        $correo = Validator::correo($_POST['correo'] ?? '');
        $clave = (string) ($_POST['clave'] ?? '');
        guardarOld(['correo' => (string) ($_POST['correo'] ?? '')]);

        $usuario = $correo === null
            ? null
            : Database::uno('SELECT * FROM usuarios WHERE correo = ?', [$correo]);

        if ($usuario === null || !password_verify($clave, (string) $usuario['contrasena_hash'])) {
            flash('error', 'Correo o contraseña incorrectos.');
            redirect('login');
        }
        if ((int) $usuario['activo'] !== 1) {
            flash('error', 'Esta cuenta está desactivada. Contacta al administrador.');
            redirect('login');
        }

        limpiarOld();
        Auth::iniciarSesion((int) $usuario['id']);
        flash('exito', 'Hola de nuevo, ' . $usuario['nombre'] . '.');
        redirect('');
    }

    public static function logout(): void
    {
        requerirPost();
        validarCsrf();
        Auth::cerrarSesion();
        flash('exito', 'Cerraste sesión correctamente.');
        redirect('');
    }

    public static function perfil(): void
    {
        Auth::requerirLogin();
        $usuario = Auth::usuario();
        $direcciones = $usuario && $usuario['rol'] === 'cliente'
            ? Database::todos('SELECT * FROM direcciones WHERE usuario_id = ? ORDER BY id DESC', [(int) $usuario['id']])
            : [];

        View::render('perfil', [
            'usuario' => $usuario,
            'direcciones' => $direcciones,
        ], 'Mi cuenta');
    }

    public static function actualizarPerfil(): void
    {
        Auth::requerirLogin();
        requerirPost();
        validarCsrf();

        $nombre = Validator::texto($_POST['nombre'] ?? '', 2, 100);
        if ($nombre === null) {
            flash('error', 'Escribe un nombre válido (al menos 2 caracteres).');
            redirect('perfil');
        }

        Database::ejecutar('UPDATE usuarios SET nombre = ? WHERE id = ?', [$nombre, (int) Auth::id()]);
        flash('exito', 'Perfil actualizado.');
        redirect('perfil');
    }

    public static function cambiarClave(): void
    {
        Auth::requerirLogin();
        requerirPost();
        validarCsrf();

        $actual = (string) ($_POST['clave_actual'] ?? '');
        $nueva = (string) ($_POST['clave_nueva'] ?? '');
        $confirmacion = (string) ($_POST['confirmacion'] ?? '');
        $usuario = Auth::usuario();

        if ($usuario === null || !password_verify($actual, (string) $usuario['contrasena_hash'])) {
            flash('error', 'Tu contraseña actual no es correcta.');
            redirect('perfil');
        }
        if (mb_strlen($nueva) < 8 || $nueva !== $confirmacion) {
            flash('error', 'La nueva contraseña debe tener al menos 8 caracteres y coincidir.');
            redirect('perfil');
        }

        Database::ejecutar(
            'UPDATE usuarios SET contrasena_hash = ? WHERE id = ?',
            [password_hash($nueva, PASSWORD_DEFAULT), (int) Auth::id()]
        );
        flash('exito', 'Contraseña actualizada.');
        redirect('perfil');
    }

    public static function recuperarForm(): void
    {
        View::render('recuperar', [], 'Recuperar contraseña');
    }

    public static function enviarRecuperacion(): void
    {
        requerirPost();
        validarCsrf();

        $correo = Validator::correo($_POST['correo'] ?? '');
        if ($correo === null) {
            flash('error', 'Ingresa un correo electrónico válido.');
            redirect('recuperar');
        }

        $usuario = Database::uno('SELECT id, nombre, correo, activo FROM usuarios WHERE correo = ?', [$correo]);
        if ($usuario !== null && (int) $usuario['activo'] === 1) {
            $tokenPlano = bin2hex(random_bytes(24));
            $tokenHash = hash('sha256', $tokenPlano);
            $expira = date('Y-m-d H:i:s', time() + 3600);

            Database::ejecutar('UPDATE recuperacion_claves SET usado = 1 WHERE usuario_id = ? AND usado = 0', [(int) $usuario['id']]);
            Database::ejecutar(
                'INSERT INTO recuperacion_claves (usuario_id, token_hash, expira_en) VALUES (?, ?, ?)',
                [(int) $usuario['id'], $tokenHash, $expira]
            );

            $enlace = url('restablecer?token=' . urlencode($tokenPlano));
            Mailer::enviar(
                (string) $usuario['correo'],
                (string) $usuario['nombre'],
                'Restablece tu contraseña en SportVibes',
                '<p>Hola ' . e($usuario['nombre']) . ':</p>'
                . '<p>Recibimos una solicitud para restablecer tu contraseña. Usa el siguiente enlace (válido por 1 hora):</p>'
                . '<p><a href="' . e($enlace) . '">' . e($enlace) . '</a></p>'
                . '<p>Si no solicitaste este cambio, ignora este mensaje.</p>',
                'confirmacion',
                null,
                false
            );

            if (SMTP_HOST === '' && APP_DEBUG) {
                flash('info', 'Modo local sin SMTP: el enlace de recuperación se guardó en Correos (/correos) y en storage/correos/.');
            }
        }

        flash('exito', 'Si tu correo está registrado, enviamos instrucciones para restablecer tu contraseña.');
        redirect('login');
    }

    public static function restablecerForm(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        $registro = self::buscarTokenValido($token);
        if ($registro === null) {
            flash('error', 'El enlace de recuperación no es válido o ya expiró.');
            redirect('recuperar');
        }

        View::render('restablecer', ['token' => $token], 'Nueva contraseña');
    }

    public static function restablecerClave(): void
    {
        requerirPost();
        validarCsrf();

        $token = trim((string) ($_POST['token'] ?? ''));
        $nueva = (string) ($_POST['clave'] ?? '');
        $confirmacion = (string) ($_POST['confirmacion'] ?? '');
        $registro = self::buscarTokenValido($token);

        if ($registro === null) {
            flash('error', 'El enlace de recuperación no es válido o ya expiró.');
            redirect('recuperar');
        }
        if (mb_strlen($nueva) < 8 || $nueva !== $confirmacion) {
            flash('error', 'La contraseña debe tener al menos 8 caracteres y coincidir.');
            redirect('restablecer?token=' . urlencode($token));
        }

        Database::ejecutar(
            'UPDATE usuarios SET contrasena_hash = ? WHERE id = ?',
            [password_hash($nueva, PASSWORD_DEFAULT), (int) $registro['usuario_id']]
        );
        Database::ejecutar('UPDATE recuperacion_claves SET usado = 1 WHERE id = ?', [(int) $registro['id']]);

        flash('exito', 'Tu contraseña se restableció. Ya puedes iniciar sesión.');
        redirect('login');
    }

    private static function buscarTokenValido(string $token): ?array
    {
        if ($token === '' || !preg_match('/^[a-f0-9]{48}$/', $token)) {
            return null;
        }
        $registro = Database::uno(
            'SELECT * FROM recuperacion_claves WHERE token_hash = ? AND usado = 0',
            [hash('sha256', $token)]
        );
        if ($registro === null || strtotime((string) $registro['expira_en']) < time()) {
            return null;
        }
        return $registro;
    }
}
