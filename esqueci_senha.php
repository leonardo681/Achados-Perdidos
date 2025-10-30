
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $conn = new mysqli("localhost", "root", "", "fmp_login");
    if ($conn->connect_error) {
        die("Erro na conexão: " . $conn->connect_error);
    }

    $result = $conn->query("SELECT * FROM usuarios WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $nova_senha = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 8);
        $senha_hash = hash('sha256', $nova_senha);

        $conn->query("UPDATE usuarios SET senha = '$senha_hash' WHERE email = '$email'");
        echo "Nova senha gerada: <strong>$nova_senha</strong>";
    } else {
        echo "E-mail não encontrado.";
    }

    $conn->close();
}
?>

<h2>Recuperar Senha</h2>
<form method="post">
    <label for="email">Digite seu e-mail:</label><br>
    <input type="email" name="email" required><br><br>
    <button type="submit">Gerar nova senha</button>
</form>
