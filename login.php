<?php
// 1. INICIA A SESSÃO: Essencial para usar $_SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Redireciona se o usuário JÁ estiver logado
if (isset($_SESSION['user_id'])) {
    header('Location: index.php?status=login_sucesso');
    exit;
}

// 3. Obtém e limpa as mensagens de status via URL
$erro = $_GET['erro'] ?? '';
$cadastro_sucesso = $_GET['cadastro'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>QUIZ - Login / Cadastro</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <nav class="main-header">
        <div class="nav-links-container">
            <a href="index.php" class="nav-link">
                 <span class="material-symbols-rounded" style="margin-right: 5px;">arrow_back</span>
                 Voltar ao Início
            </a>
        </div>
    </nav>
    
    <div class="auth-wrapper">
        <div class="auth-box quiz-box">
            <h1 class="auth-main-title">Acesso à Plataforma</h1>

            <?php if ($erro === 'credenciais'): ?>
                <p class="status-message error">❌ E-mail ou senha inválidos. Tente novamente.</p>
            <?php elseif ($erro === 'senhas_diferentes'): ?>
                <p class="status-message error">❌ As senhas digitadas não coincidem. Tente novamente.</p>
            <?php elseif ($cadastro_sucesso === 'sucesso'): ?>
                <p class="status-message success">✅ Cadastro realizado! Faça seu login para continuar.</p>
            <?php endif; ?>

            <div class="auth-toggle">
                <button class="auth-toggle-btn active" data-mode="login">Entrar</button>
                <button class="auth-toggle-btn" data-mode="signup">Cadastrar</button>
            </div>

            <form class="auth-form login-mode active" id="login-form" action="processa_login.php" method="POST">
                <h2 class="auth-title">Entrar na Conta</h2>
                <div class="form-group">
                    <input type="email" name="email" id="login-email" placeholder="E-mail" required />
                </div>
                <div class="form-group">
                    <input type="password" name="password" id="login-password" placeholder="Senha" required />
                </div>
                <input type="hidden" name="action" value="login">
                <button type="submit" class="auth-submit-btn">Entrar</button>
            </form>

            <form class="auth-form signup-mode" id="signup-form" action="processa_login.php" method="POST">
                <h2 class="auth-title">Crie sua Conta</h2>
                <div class="form-group">
                    <input type="text" name="name" id="signup-name" placeholder="Nome Completo" required />
                </div>
                 <div class="form-group">
                    <input type="email" name="email" id="signup-email" placeholder="E-mail" required />
                </div>
                <div class="form-group">
                    <input type="password" name="password" id="signup-password" placeholder="Senha" required />
                </div>
                <div class="form-group">
                    <input type="password" name="confirm_password" id="signup-confirm-password" placeholder="Confirmar Senha" required />
                </div>
                <input type="hidden" name="action" value="signup">
                <button type="submit" class="auth-submit-btn">Cadastrar</button>
            </form>
        </div>
    </div>
    
    <script src="script.js"></script>
  </body>
</html>