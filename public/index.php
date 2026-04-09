<?php

session_start();

require_once '../src/bootstrap.php';
require_once '../src/conexao.php';

$url    = strtok($_SERVER['REQUEST_URI'], '?');
$method = $_SERVER['REQUEST_METHOD'];

// --- Autenticação ---

$rotasPublicas = ['/', '/login'];
$logado        = !empty($_SESSION['usuario_id']);

if (!$logado && !in_array($url, $rotasPublicas, true)) {
    header('Location: /login');
    exit;
}

// --- Login POST ---

if ($url === '/login' && $method === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nome, senha FROM tb_users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id']   = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        header('Location: /admin');
        exit;
    }

    $erroLogin = 'E-mail ou senha inválidos.';
}

// --- Logout ---

if ($url === '/logout') {
    session_destroy();
    header('Location: /login');
    exit;
}

// --- Roteamento ---

$pagina = match($url) {
    '/'               => 'home',
    '/login'          => 'login',
    '/admin'          => 'admin',
    '/admin/usuarios' => 'usuarios',
    default           => '404',
};

view($pagina);

function view(string $nome): void
{
    include '../src/views/_layout/head.phtml';
    include '../src/views/_components/menu.phtml';
    include "../src/views/{$nome}.phtml";
    include '../src/views/_layout/footer.phtml';
}
