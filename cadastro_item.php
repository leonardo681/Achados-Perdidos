
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: admin/login.php");
    exit();
}
$conexao = mysqli_connect("localhost", "root", "", "fmp_login");
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_item = mysqli_real_escape_string($conexao, $_POST['nome_item']);
$tipo_item = isset($_POST['tipo_item']) ? $_POST['tipo_item'] : '';
$data_hora = isset($_POST['data_hora']) ? $_POST['data_hora'] : '';
$observacao = isset($_POST['observacao']) ? $_POST['observacao'] : '';
    $sala = mysqli_real_escape_string($conexao, $_POST['sala']);
    $periodo = mysqli_real_escape_string($conexao, $_POST['periodo']);
    $disciplina = mysqli_real_escape_string($conexao, $_POST['disciplina']);
    $local_sala = mysqli_real_escape_string($conexao, isset($_POST['local_sala']) ? $_POST['local_sala'] : '');
    $horario_data = mysqli_real_escape_string($conexao, $_POST['horario_data']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
    $categoria = mysqli_real_escape_string($conexao, $_POST['categoria']);
    $status = 'Perdido';

    $imagem = "";
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $imagem = basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $imagem);
    }

    $sql = "INSERT INTO itens_achados (nome_item, tipo_item, descricao, imagem, data_hora, local_sala, observacao, status)
            VALUES ('$nome_item', '$tipo_item', '$descricao', '$imagem', '$data_hora', '$local_sala', '$observacao', '$status')";
    mysqli_query($conexao, $sql);
    $mensagem = "Item cadastrado com sucesso!";
}
?>

<link rel="stylesheet" href="css/style.css">
<div class="login-container" style="max-width: 700px;">
    <h2>Cadastro de Item</h2>
    <form method="post" enctype="multipart/form-data">
        <label>Nome do Item:</label>
        <input type="text" name="nome_item" required><br>
        <label>Sala:</label>
        <input type="text" name="sala"><br>
        <label>Período:</label>
        <input type="text" name="periodo"><br>
        <label>Disciplina:</label>
        <input type="text" name="disciplina"><br>
        <label>Local:</label>
        <input type="text" name="local_sala"><br>
        <label>Modelo/Marca:</label>
        <label>Data e Hora:</label>
        <input type="datetime-local_sala" name="horario_data" value="2025-06-09T03:16" required><br>
        <label>Descrição:</label>
        <textarea name="descricao"></textarea><br>
        <label>Categoria:</label>
        <select name="categoria">
            <option value="Roupas">Roupas</option>
            <option value="Utensílios">Utensílios</option>
            <option value="Eletrônicos">Eletrônicos</option>
        </select><br>
        <label>Foto:</label>
        <input type="file" name="imagem" accept="image/*"><br><br>
        <div style="text-align: center; margin-top: 20px;">
        <button type="submit">Cadastrar</button>
</div>

    </form>
    <br>
    <div style="text-align: center; margin-top: 20px;">
  <a href="area_funcionario.php">Voltar</a> |
  <a href="includes/logout.php" style="color: blue;">Sair</a>
</div>

    <p style="color: green;"><?php echo $mensagem; ?></p>
</div>
