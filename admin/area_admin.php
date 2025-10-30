
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php");
    exit();
}
include_once '../includes/config.php';
include_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = hash('sha256', $_POST['senha']);
    $tipo = $_POST['tipo'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];

    $foto_func = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto_func = basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto_func);
    }

    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo, cpf, endereco, telefone, data_nascimento) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senha, $tipo, $cpf, $endereco, $telefone, $data_nascimento]);
    header("Location: area_admin.php");
    exit();
}
?>

<link rel="stylesheet" href="../css/style.css">

<div class="login-container" style="max-width: 700px;">
    
    <h2>Painel Administrativo</h2>
    <p>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</p>

    <h3>Usuários Cadastrados</h3>
    <ul>
        
    <?php
    $stmt = $pdo->prepare("SELECT * FROM usuarios");
    $stmt->execute();
    while ($user = $stmt->fetch()) {
        echo '<li>';
        if (!empty($user['foto'])) {
        echo '<img src="../uploads/' . htmlspecialchars($user['foto']) . '" width="80" style="border-radius: 6px;"><br>';
    }
    echo '<strong>Nome:</strong> ' . htmlspecialchars($user['nome']) . ' (' . htmlspecialchars($user['tipo']) . ')<br>';
        echo '<strong>Email:</strong> ' . htmlspecialchars($user['email']) . '<br>';
        echo '<strong>CPF:</strong> ' . htmlspecialchars($user['cpf']) . '<br>';
        echo '<strong>Telefone:</strong> ' . htmlspecialchars($user['telefone']) . '<br>';
        echo '<strong>Endereço:</strong> ' . htmlspecialchars($user['endereco']) . '<br>';
        echo '<a href="editar_usuario.php?id=' . $user['id'] . '">Editar</a>';
        if ($user['tipo'] !== 'admin') {
            echo ' | <a href="excluir_usuario.php?id=' . $user['id'] . '">Excluir</a>';
        }
        echo '</li><hr>';
    }
    ?>
    </ul>

    <h3>Cadastrar Novo Funcionário</h3>
    <form method="post" enctype="multipart/form-data">
        <label>Nome Completo:</label><br>
        <input type="text" name="nome" required><br>
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        <label>Senha:</label><br>
        <input type="password" name="senha" required><br>
        <label>Tipo:</label><br>
        <select name="tipo" required>
            <option value="professor">Funcionário</option>
            <option value="aluno">Aluno</option>
        </select><br>
        <label>CPF:</label><br>
        <input type="text" name="cpf" required><br>
        <label>Telefone:</label><br>
        <input type="text" name="telefone" required><br>
        <label>Endereço:</label><br>
        <input type="text" name="endereco" required><br>
        <label>Data de Nascimento:</label><br>
        <input type="date" name="data_nascimento" required><br>
        <label>Foto do Funcionário:</label><br>
        <input type="file" name="foto" accept="image/*"><br><br>
        <div style="text-align: center; margin-top: 15px;">
        <button type="submit">Cadastrar</button>
        </div>

        <div style="text-align: center; margin-top: 15px;">
  <a href="../includes/logout.php" style="color: red;">Sair</a>
</div>
    </form>
</div>
