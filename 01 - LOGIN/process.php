<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function fm_login_resposta($titulo, $mensagem) {
    $titulo = htmlspecialchars($titulo, ENT_QUOTES, "UTF-8");
    $mensagem = htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8");

    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.$titulo.' | FOCUS MED</title><style>*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f3ed;font-family:Arial,sans-serif;color:#173d32;padding:20px}.card{max-width:460px;width:100%;background:white;border-radius:20px;padding:40px;text-align:center;box-shadow:0 12px 45px #173d3212}h1{font-family:Georgia,serif;color:#075b43}p{line-height:1.7;color:#718078}a{display:inline-block;background:#075b43;color:white;text-decoration:none;padding:14px 24px;border-radius:9px;margin-top:15px}</style></head><body><main class="card"><h1>FOCUS MED</h1><h2>'.$titulo.'</h2><p>'.$mensagem.'</p><a href="index.php">Voltar ao login</a></main></body></html>';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$email = strtolower(trim($_POST["email"] ?? ""));
$senha = $_POST["senha"] ?? "";

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === "") {
    fm_login_resposta("Dados inválidos", "Informe seu e-mail e sua senha.");
}

try {
    require_once __DIR__ . "/../13 - BANCO DE DADOS/conexoes/database.php";

    $pdo = fm_db();

    $consulta = $pdo->prepare("
        SELECT id, nome, email, senha_hash
        FROM usuarios
        WHERE email = :email AND ativo = 1
        LIMIT 1
    ");

    $consulta->execute(["email" => $email]);
    $usuario = $consulta->fetch();

    if (!$usuario || !password_verify($senha, $usuario["senha_hash"])) {
        fm_login_resposta("Acesso não autorizado", "E-mail ou senha incorretos. Confira seus dados ou crie uma conta.");
    }

    session_regenerate_id(true);

    $_SESSION["usuario_id"] = (int)$usuario["id"];
    $_SESSION["usuario_nome"] = $usuario["nome"];
    $_SESSION["usuario_email"] = $usuario["email"];
    $_SESSION["autenticado"] = true;

    header("Location: ../04 - INÍCIO/");
    exit;

} catch (Throwable $e) {
    error_log("FOCUS MED login: " . $e->getMessage());
    fm_login_resposta("Erro ao entrar", "Não foi possível acessar o banco de dados. Verifique a configuração e tente novamente.");
}