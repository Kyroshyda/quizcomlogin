<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// =================================================================
// SIMULAÇÃO DE BANCO DE DADOS (Substituir por conexão real ao DB)
// =================================================================
$usuarios_mock = [
    // E-mail (chave) => [id, nome, senha_hash (senha em texto simples para simulação)]
    'teste@quiz.com' => ['id' => 101, 'name' => 'Teste Quiz', 'senha_hash' => '123456'],
    'user@quiz.com' => ['id' => 102, 'name' => 'Usuario Exemplo', 'senha_hash' => 'senhaforte'],
];
// NOTA: Em produção, você USARIA `password_hash()` e `password_verify()`!
// =================================================================


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $action = $_POST['action'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Processamento de LOGIN
    if ($action == 'login') {
        
        if (array_key_exists($email, $usuarios_mock)) {
            $user = $usuarios_mock[$email];
            
            // SIMULAÇÃO DE VERIFICAÇÃO DE SENHA
            if ($password === $user['senha_hash']) {
                
                // Login bem-sucedido: Cria as variáveis de sessão
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $email;
                
                header('Location: index.php?status=login_sucesso');
                exit;
            }
        }
        
        // Login falhou (Usuário não encontrado OU Senha incorreta)
        header('Location: login.php?erro=credenciais');
        exit;
    }
    
    // Processamento de CADASTRO
    if ($action == 'signup') {
        $name = trim($_POST['name'] ?? '');
        $confirm_password = trim($_POST['confirm_password'] ?? '');
        
        // 1. Verifica se as senhas coincidem
        if ($password !== $confirm_password) {
            header('Location: login.php?erro=senhas_diferentes');
            exit;
        }

        // 2. Na vida real, o usuário seria adicionado ao DB AQUI
        
        // 3. Simulação de Sucesso (apenas redireciona para a página de login com a mensagem)
        // Você pode simular o login imediato removendo o 'Location: login.php...' e fazendo:
        // $_SESSION['user_id'] = mt_rand(200, 999);
        // ... e redirecionando para index.php.
        
        header('Location: login.php?cadastro=sucesso');
        exit;
    }
}

// Se o acesso for direto ou sem ação, redireciona para a página de login
header('Location: login.php');
exit;
?>