<?php
include_once __DIR__ . '/includes/auth.php';
?>
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if(isset($_GET['logout'])) {
    logout();
    header("Location: /projeto/");
    exit;
}

$error = '';
$userType = 'aluno';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $userType = $_POST['user_type'];
    
    if(loginUser($email, $password, $userType)) {
        header("Location: " . (isAdmin() ? "/projeto/admin/" : "/projeto/dashboard.php"));
        exit;
    } else {
        $error = 'E-mail ou senha incorretos';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achados e Perdidos - FMPSC</title>
    <link rel="icon" href="/projeto/img/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/projeto/css/style.css">
</head>
<body>
    <div class="login-container">
        <!-- Menu Hamburguer -->
        <div class="hamburger-menu" onclick="openAdminMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <!-- Logo -->
        <img src="/projeto/img/logo-fmpsc.png" alt="FMPSC" class="login-logo">
        
        <!-- Título -->
        <h1 class="login-title">
            <i class="fas fa-box-open"></i>
            Achados e Perdidos
        </h1>
        
        <?php if($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="user-toggle">
                <button type="button" id="btnAluno" class="active" onclick="setUserType('aluno')">Aluno</button>
                <button type="button" id="btnFuncionario" onclick="setUserType('funcionario')">Funcionário</button>
            </div>
            <input type="hidden" name="user_type" id="user_type" value="aluno">
            
            <div class="form-group">
                <label for="email">E-mail institucional</label>
                <input type="email" id="email" name="email" placeholder="@edu.fmpsc.br" required>
            </div>
            
            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>
            
            <button type="submit" class="btn-login">Entrar</button>
        </form>
        
        <a href="/projeto/recuperar-senha.php" class="forgot-password">Esqueci minha senha</a>
    </div>

    <script>
    function setUserType(type) {
        document.getElementById('user_type').value = type;
        document.getElementById('btnAluno').classList.remove('active');
        document.getElementById('btnFuncionario').classList.remove('active');
        event.target.classList.add('active');
    }
    
    function openAdminMenu() {
        window.location.href = "/projeto/admin/login.php";
    }
    </script>
</body>
</html>