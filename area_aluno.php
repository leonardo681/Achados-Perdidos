
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'aluno') {
    header("Location: admin/login.php");
    exit();
}
include_once 'includes/config.php';
include_once 'includes/header.php';

$conexao = mysqli_connect("localhost", "root", "", "fmp_login");

$busca = isset($_GET['busca']) ? mysqli_real_escape_string($conexao, $_GET['busca']) : '';
$query = "SELECT nome_item, local_sala, data_hora FROM itens_achados WHERE status = 'Perdido'";
if (!empty($busca)) {
    $query .= " AND nome_item LIKE '%$busca%'";
}
$resultado = mysqli_query($conexao, $query);
?>

<link rel="stylesheet" href="css/style.css">

<h2>Área do Aluno</h2>
<p style="text-align: center;">Bem-vindo, <?php echo $_SESSION['nome']; ?>!</p>


<h3 style="text-align: center;">Objetos Perdidos</h3>

<div style="text-align: center; margin-top: 15px;">
  <form method="get" action="">
    <input type="text" name="busca" placeholder="Buscar objeto..." value="<?php echo htmlspecialchars($busca); ?>">
    <button type="submit">Buscar</button>
  </form>
</div><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Nome do Objeto</th>
        <th>Local Encontrado</th>
        <th>Data e Hora</th>
    </tr>
    <?php while ($item = mysqli_fetch_assoc($resultado)) : ?>
    <tr>
        <td><?php echo htmlspecialchars($item['nome_item']); ?></td>
        <td><?php echo htmlspecialchars($item['local_sala']); ?></td>
        <td><?php echo htmlspecialchars($item['data_hora']); ?></td>
    </tr>

    <?php endwhile; ?>
</table>
<div style="text-align: center; margin-top: 15px;">
    <a href="includes/logout.php" style="color: red;">Sair</a>
</div>

<?php include_once 'includes/footer.php'; ?>
