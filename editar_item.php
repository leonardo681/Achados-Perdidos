<?php
$conexao = mysqli_connect("localhost", "root", "", "fmp_login");
$mensagem = "";

// Verifica se é edição
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($conexao, "SELECT * FROM itens WHERE id = $id");
    $item = mysqli_fetch_assoc($query);
}

// Processa edição
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nome_item = $_POST['nome_item'];
    $sala = $_POST['sala'];
    $periodo = $_POST['periodo'];
    $disciplina = $_POST['disciplina'];
    $local = $_POST['local'];
    $modelo_marca = $_POST['modelo_marca'];
    $horario_data = $_POST['horario_data'];
    $descricao = $_POST['descricao'];

    $sql = "UPDATE itens SET 
        nome_item='$nome_item', 
        sala='$sala', 
        periodo='$periodo',
        disciplina='$disciplina', 
        local='$local', 
        modelo_marca='$modelo_marca',
        horario_data='$horario_data', 
        descricao='$descricao' 
        WHERE id='$id'";

    if (mysqli_query($conexao, $sql)) {
        $mensagem = "Item atualizado com sucesso!";
    } else {
        $mensagem = "Erro ao atualizar: " . mysqli_error($conexao);
    }
    
    // Atualiza dados exibidos após edição
    $query = mysqli_query($conexao, "SELECT * FROM itens WHERE id = $id");
    $item = mysqli_fetch_assoc($query);
    mysqli_close($conexao);
    header("Location: area_funcionario.php");
    exit();
}

mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <title>Editar Item</title>
</head>
<body>
    <div class="container">
        <h2>Editar Item</h2>
        <?php if($mensagem): ?>
            <p><strong><?= $mensagem ?></strong></p>
        <?php endif; ?>

        <form method="POST" action="" class="formulario">
            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                <label for="nome_item">Nome do item:</label>
                <input type="text" name="nome_item" value="<?= $item['nome_item'] ?>" required>
                <label for="sala">Sala:</label>
                <input type="text" name="sala" value="<?= $item['sala'] ?>" required>
                <label for="periodo">Período:</label>
                <input type="text" name="periodo" value="<?= $item['periodo'] ?>" required>
                <label for="disciplina">Disciplina:</label>
                <input type="text" name="disciplina" value="<?= $item['disciplina'] ?>" required>
                <label for="local">Local:</label>
                <input type="text" name="local" value="<?= $item['local'] ?>" required>
                <label for="modelo_marca">Modelo/Marca:</label>
                <input type="text" name="modelo_marca" value="<?= $item['modelo_marca'] ?>" required>
                <label for="horario_data">Horário e data:</label>
                <input type="text" name="horario_data" value="<?= $item['horario_data'] ?>" required>
                <label for="descricao">Descrição:</label>
                <input type="text" name="descricao" value="<?= $item['descricao'] ?>" required>
                <button type="submit" class="botao">Salvar Alterações</button>
        </form>
    </div>
</body>
</html>
