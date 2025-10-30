
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = hash('sha256', $_POST['senha']);
    $tipo = $_POST['tipo'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];

    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo, cpf, endereco, telefone, data_nascimento) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senha, $tipo, $cpf, $endereco, $telefone, $data_nascimento]);

    header("Location: area_admin.php");
    exit();
}
?>

<h2>Cadastrar Novo Usuário</h2>
<form method="post">
    <label>Nome completo:</label><br>
    <input type="text" name="nome" required><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" required><br>

    <label>Senha:</label><br>
    <input type="password" name="senha" required><br>

    <label>Tipo:</label><br>
    <select name="tipo">
        <option value="aluno">Aluno</option>
        <option value="professor">Funcionário</option>
        <option value="admin">Administrador</option>
    </select><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf" required><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco" required><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" required><br>

    <label>Data de Nascimento:</label><br>
    <input type="date" name="data_nascimento" required><br><br>

    <button type="submit">Cadastrar</button>
</form>
