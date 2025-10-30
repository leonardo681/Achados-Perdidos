<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include_once '../includes/config.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];
    $email = $_POST['email'];
    $cpf = $_POST['cpf'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $data_nascimento = $_POST['data_nascimento'];

    $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, tipo = ?, email = ?, cpf = ?, telefone = ?, endereco = ?, data_nascimento = ? WHERE id = ?");
    $stmt->execute([$nome, $tipo, $email, $cpf, $telefone, $endereco, $data_nascimento, $id]);

    header("Location: area_admin.php");
    exit();
} else {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
}
?>

<h2>Editar Usuário</h2>
<form method="post">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($user['nome']); ?>" required><br>

    <label>Tipo:</label><br>
    <select name="tipo">
        <option value="aluno" <?php if($user['tipo']=='aluno') echo 'selected'; ?>>Aluno</option>
        <option value="professor" <?php if($user['tipo']=='professor') echo 'selected'; ?>>Funcionário</option>
        <option value="admin" <?php if($user['tipo']=='admin') echo 'selected'; ?>>Administrador</option>
    </select><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf" value="<?php echo htmlspecialchars($user['cpf']); ?>" required><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?php echo htmlspecialchars($user['telefone']); ?>" required><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco" value="<?php echo htmlspecialchars($user['endereco']); ?>" required><br>

    <label>Data de Nascimento:</label><br>
    <input type="date" name="data_nascimento" value="<?php echo htmlspecialchars($user['data_nascimento']); ?>" required><br><br>

    <button type="submit">Salvar Alterações</button>
</form>

</body>
</html>
