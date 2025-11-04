<?php
include('../../conexao.php');


// Inserir novo atendente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    $sql = "INSERT INTO atendentes (nome) VALUES ('$nome')";
    mysqli_query($con, $sql);
    header("Location: atendentes.php");
    exit;
}

// Buscar atendentes
$result = mysqli_query($con, "SELECT * FROM atendentes");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atendentes</title>
</head>
<body>
    <h1>Atendentes</h1>

    <form method="POST">
        <h2>Cadastro de um novo atendente</h2>
        <input type="text" name="nome" placeholder="Nome do atendente" required>
        <button type="submit">Salvar</button>
    </form>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Id</th>
                <th>Atendente</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nome'] ?></td>
                    <td>
                        <a href="editar_atendente.php?id=<?= $row['id'] ?>">Editar</a>
                        <a href="excluir_atendente.php?id=<?= $row['id'] ?>">Excluir</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
