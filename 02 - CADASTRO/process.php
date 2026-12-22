<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function fm_resposta($titulo, $mensagem, $link = "index.php", $texto = "Voltar") {
    $titulo = htmlspecialchars($titulo, ENT_QUOTES, "UTF-8");
    $mensagem = htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8");
    $link = htmlspecialchars($link, ENT_QUOTES, "UTF-8");
    $texto = htmlspecialchars($texto, ENT_QUOTES, "UTF-8");

    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.$titulo.' | FOCUS MED</title><style>*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f3ed;font-family:Arial,sans-serif;color:#173d32;padding:20px}.card{max-width:480px;width:100%;background:white;border-radius:20px;padding:40px;text-align:center;box-shadow:0 12px 45px #173d3212}h1{font-family:Georgia,serif;color:#075b43}p{line-height:1.7;color:#718078}a{display:inline-block;background:#075b43;color:white;text-decoration:none;padding:14px 24px;border-radius:9px;margin-top:15px}</style></head><body><main class="card"><h1>FOCUS MED</h1><h2>'.$titulo.'</h2><p>'.$mensagem.'</p><a href="'.$link.'">'.$texto.'</a></main></body></html>';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$senha = $_POST["senha"] ?? "";
$confirmar = $_POST["confirmar_senha"] ?? "";
$termos = $_POST["termos"] ?? "";

if ($nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === "" || $confirmar === "") {
    fm_resposta("Dados inválidos", "Confira todos os campos e tente novamente.");
}

if (strlen($senha) < 8) {
    fm_resposta("Senha muito curta", "Sua senha precisa ter pelo menos 8 caracteres.");
}

if ($senha !== $confirmar) {
    fm_resposta("Senhas diferentes", "As duas senhas precisam ser iguais.");
}

if ($termos !== "1") {
    fm_resposta("Termos necessários", "Aceite os termos para continuar.");
}

try {
    require_once __DIR__ . "/../13 - BANCO DE DADOS/conexoes/database.php";

    $pdo = fm_db();

    $consulta = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
    $consulta->execute(["email" => $email]);

    if ($consulta->fetch()) {
        fm_resposta("E-mail já cadastrado", "Já existe uma conta com esse endereço de e-mail.", "../01 - LOGIN/");
    }

    $hash = password_hash($senha, PASSWORD_DEFAULT);

    $inserir = $pdo->prepare("
        INSERT INTO usuarios (nome, email, senha_hash)
        VALUES (:nome, :email, :senha)
    ");

    $inserir->execute([
        "nome" => $nome,
        "email" => $email,
        "senha" => $hash
    ]);

    fm_resposta("Conta criada!", "Seu cadastro foi salvo com sucesso. Agora você já pode entrar no FOCUS MED.", "../01 - LOGIN/", "Ir para o login");

} catch (Throwable $e) {
    error_log("FOCUS MED cadastro: " . $e->getMessage());
    fm_resposta("Não foi possível concluir", "Ocorreu um problema ao salvar seu cadastro. Confira a configuração do banco de dados e tente novamente.");
}