<?php
include_once __DIR__ . '/../includes/auth.php';
?>
<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if(loginUser($email, $password, 'admin')) {
        header("Location: /projeto/admin/");
        exit;
    } else {
        $error = 'Credenciais administrativas inválidas';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo - FMPSC</title>
    <link rel="stylesheet" href="/projeto/css/style.css">
    <style>
        .admin-login-container {
            max-width: 400px;
            margin: 5% auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }
        
        .admin-login-container h2 {
            color: var(--fmpsc-blue);
            text-align: center;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <form method="POST">
            <h2><i class="fas fa-shield-alt"></i> Acesso Administrativo</h2>
            
            <?php if($error): ?>
            <div class="error-message"><?= $error ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="email">E-mail administrativo</label>
                <input type="email" id="email" name="email" placeholder="admin@fmpsc.edu.br" required>
            </div>
            
            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>
            
            <button type="submit" class="btn-login">Acessar Painel</button>
        </form>
<div style="margin-top: 10px;"><button class="btn-login" onclick="location.href='../index.php'">Voltar ao Início</button></div>

    </div>
</body>
</html>