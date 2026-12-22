<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$erro = $_SESSION["erro"] ?? "";
unset($_SESSION["erro"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Criar conta | FOCUS MED</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,sans-serif;background:#f4f3ed;color:#173d32;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:30px 16px}
.container{width:100%;max-width:460px;background:#fff;border-radius:22px;padding:42px;box-shadow:0 12px 45px #173d3212}
.logo{text-align:center;margin-bottom:30px}
.logo h1{font-family:Georgia,serif;font-size:30px;letter-spacing:3px;color:#075b43}
.logo p{font-size:11px;letter-spacing:3px;color:#82958a;margin-top:7px}
h2{font-family:Georgia,serif;font-size:27px;margin-bottom:9px}
.subtitulo{color:#849188;font-size:14px;line-height:1.6;margin-bottom:25px}
.campo{margin-bottom:17px}
label{display:block;font-size:12px;font-weight:600;margin-bottom:8px;color:#365448}
input{width:100%;height:47px;border:1px solid #dce4dc;border-radius:9px;padding:0 14px;font-size:14px;outline:none;background:#fcfdfb}
input:focus{border-color:#168263;box-shadow:0 0 0 3px #16826315}
.termos{display:flex;gap:9px;align-items:flex-start;font-size:12px;color:#718078;line-height:1.5;margin:20px 0}
.termos input{width:15px;height:15px;margin-top:2px;flex-shrink:0}
button{width:100%;height:49px;background:#075b43;color:white;border:0;border-radius:9px;font-size:14px;font-weight:600;cursor:pointer}
button:hover{background:#064a37}
.login{text-align:center;margin-top:23px;font-size:13px;color:#78877e}
a{color:#087252;text-decoration:none;font-weight:600}
.erro{background:#fff0ed;color:#a33b2e;padding:12px;border-radius:8px;font-size:13px;margin-bottom:18px}
@media(max-width:480px){.container{padding:30px 22px}}
</style>
</head>
<body>
<main class="container">
<div class="logo">
<h1>FOCUS MED</h1>
<p>FAMERP 2028</p>
</div>
<h2>Crie sua conta</h2>
<p class="subtitulo">Comece a organizar sua rotina e acompanhar sua jornada rumo à Medicina.</p>
<?php if ($erro): ?><div class="erro"><?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<form action="process.php" method="POST">
<div class="campo">
<label for="nome">Nome completo</label>
<input id="nome" name="nome" type="text" placeholder="Digite seu nome completo" autocomplete="name" required>
</div>
<div class="campo">
<label for="email">E-mail</label>
<input id="email" name="email" type="email" placeholder="seuemail@exemplo.com" autocomplete="email" required>
</div>
<div class="campo">
<label for="senha">Senha</label>
<input id="senha" name="senha" type="password" placeholder="Crie uma senha com pelo menos 8 caracteres" minlength="8" autocomplete="new-password" required>
</div>
<div class="campo">
<label for="confirmar_senha">Confirme sua senha</label>
<input id="confirmar_senha" name="confirmar_senha" type="password" placeholder="Digite sua senha novamente" minlength="8" autocomplete="new-password" required>
</div>
<label class="termos">
<input type="checkbox" name="termos" value="1" required>
<span>Confirmo que li e aceito os termos de uso da plataforma.</span>
</label>
<button type="submit">Criar minha conta</button>
</form>
<p class="login">Já possui uma conta? <a href="../01 - LOGIN/">Entrar</a></p>
</main>
<script>
document.querySelector("form").addEventListener("submit",function(e){
const senha=document.getElementById("senha").value;
const confirmar=document.getElementById("confirmar_senha").value;
if(senha!==confirmar){e.preventDefault();alert("As senhas não coincidem.");}
});
</script>
</body>
</html>