<?php
$conexao = mysqli_connect("localhost", "root", "", "pi");
$resultado = mysqli_query($conexao, "SELECT * FROM itens");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <title>Itens Cadastrados</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h2>Itens Cadastrados</h2>

        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Sala</th>
                <th>Ações</th>
            </tr>
            <?php while($item = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?= $item['id'] ?></td>
                    <td><?= $item['nome_item'] ?></td>
                    <td><?= $item['sala'] ?></td>
                    <td>
                        <a href="editar_item.php?id=<?= $item['id'] ?>">Editar</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
