
<?php
function loginUser($email, $senha) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && hash_equals($user['senha'], hash('sha256', $senha))) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['tipo'] = $user['tipo'];
        $_SESSION['nome'] = $user['nome'];

        if ($user['tipo'] === 'admin') {
            header("Location: area_admin.php");
        } elseif ($user['tipo'] === 'professor') {
            header("Location: area_funcionario.php");
        } elseif ($user['tipo'] === 'aluno') {
            header("Location: area_aluno.php");
        } else {
            echo "<p style='color: red;'>Tipo de usuário desconhecido.</p>";
        }
        exit();
    } else {
        return false;
    }
}
?>

<?php
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>
