<?php
session_start();

if (isset($_SESSION["usuario_id"])) {
    header("Location: ../04 - INÍCIO/index.php");
    exit;
}

$erro = $_SESSION["erro_login"] ?? "";
unset($_SESSION["erro_login"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#183d2d">

    <title>Entrar | FOCUS MED</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="login-page">

        <section class="login-visual">

            <header class="brand">
                <div class="brand-symbol">F</div>
                <span>FOCUS MED</span>
            </header>

            <div class="visual-content">
                <span class="eyebrow">SUA JORNADA COMEÇA AQUI</span>

                <h1>
                    Grandes sonhos
                    exigem <em>constância.</em>
                </h1>

                <p>
                    Cada dia de dedicação aproxima você
                    da medicina que sempre sonhou.
                </p>
            </div>

            <footer class="visual-footer">
                <span>FAMERP 2028</span>
                <span>SEU FOCO. SUA JORNADA. SEU FUTURO.</span>
            </footer>

        </section>

        <section class="login-panel">

            <div class="login-container">

                <div class="mobile-brand">
                    <div class="brand-symbol">F</div>
                    <span>FOCUS MED</span>
                </div>

                <div class="welcome">
                    <span class="eyebrow">ÁREA DO ESTUDANTE</span>

                    <h2>Bem-vindo de volta.</h2>

                    <p>
                        Entre na sua conta e continue sua jornada.
                    </p>
                </div>

                <?php if (!empty($erro)): ?>
                    <div class="error-message">
                        <?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?>
                    </div>
                <?php endif; ?>

                <form action="process.php" method="POST">

                    <div class="field-group">
                        <label for="email">E-mail</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Digite seu e-mail"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="field-group">

                        <div class="password-heading">
                            <label for="password">Senha</label>

                            <a href="../03 - RECUPERAR SENHA/index.php">
                                Esqueceu a senha?
                            </a>
                        </div>

                        <div class="password-input">

                            <input
                                type="password"
                                id="password"
                                name="senha"
                                placeholder="Digite sua senha"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="Mostrar senha"
                            >
                                Mostrar
                            </button>

                        </div>
                    </div>

                    <button class="login-button" type="submit">
                        Entrar na plataforma
                        <span>→</span>
                    </button>

                </form>

                <div class="register-link">
                    Ainda não possui uma conta?

                    <a href="../02 - CADASTRO/index.php">
                        Criar conta
                    </a>
                </div>

                <footer class="login-footer">
                    FOCUS MED <span>·</span> FAMERP 2028
                </footer>

            </div>

        </section>

    </main>

    <script src="script.js"></script>

</body>
</html>
