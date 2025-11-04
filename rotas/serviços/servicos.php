<?php
include('../../conexao.php');


// Inserir novo serviço
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    $sql = "INSERT INTO servicos (nome) VALUES ('$nome')";
    mysqli_query($con, $sql);
    header("Location: servicos.php");
    exit;
}

// Buscar serviços
$result = mysqli_query($con, "SELECT * FROM servicos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Serviços</title>
</head>
<body>
    <h1>Serviços</h1>

    <form method="POST">
        <h2>Cadastro de um novo serviço</h2>
        <input type="text" name="nome" placeholder="Nome do serviço" required>
        <button type="submit">Salvar</button>
    </form>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Id</th>
                <th>Serviço</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nome'] ?></td>
                    <td>
                        <a href="editar_servico.php?id=<?= $row['id'] ?>">Editar</a>
                        <a href="excluir_servico.php?id=<?= $row['id'] ?>">Excluir</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
