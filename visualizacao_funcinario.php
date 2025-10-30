<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: admin/login.php");
    exit();
}
include_once 'includes/config.php';
include_once 'includes/header.php';
$conexao = mysqli_connect("localhost", "root", "", "fmp_login");
$mensagem = "";
// para foto
$resultado = mysqli_query($conexao, "SELECT * FROM itens");
?>
<link rel="stylesheet" href="css/style.css">
<div class="container">
    <h2>Área do Funcionário</h2>
    <p>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</p><br>
    <div class="itens">
        <?php while ($item = mysqli_fetch_assoc($resultado)) : ?>
            <div class="item">
                <h4><?php echo $item['nome_item']; ?></h4>
                <?php if (!empty($item['foto'])) : ?>
                    <img src="<?php echo $item['foto']; ?>" alt="Foto do item" width="150"
                    onclick="abrirModal(
                    '<?php echo addslashes($item['nome_item']); ?>',
                    '<?php echo addslashes($item['periodo']); ?>',
                    '<?php echo addslashes($item['sala']); ?>',
                    '<?php echo addslashes($item['disciplina']); ?>',
                    '<?php echo addslashes($item['local']); ?>',
                    '<?php echo addslashes($item['modelo_marca']); ?>',
                    '<?php echo addslashes($item['horario_data']); ?>',
                    '<?php echo addslashes($item['descricao']); ?>',
                    '<?php echo $item['foto']; ?>'
                    )">
                <?php else : ?>
                    <p>Sem foto disponível</p>
                <?php endif; ?>
            </div>
            <hr>
        <?php endwhile; ?>
    </div>

    

    <a href="area_funcionario.php" class="btn-login">Cadastrar item</a>
</div>

<div id="meuModal" class="modal">
    <div class="modal-conteudo">
        <span class="fechar" onclick="fecharModal()">&times;</span>
        <img id="modal-img" src="" alt="Imagem do Item">
        <h2 id="modal-titulo"></h2>
        <p id="modal-periodo"></p>
        <p id="modal-sala"></p>
        <p id="modal-disciplina"></p>
        <p id="modal-local"></p>
        <p id="modal-modelo"></p>
        <p id="modal-horario"></p>
        <p id="modal-descricao"></p>
    </div>
</div>
<script src="script.js"></script>

