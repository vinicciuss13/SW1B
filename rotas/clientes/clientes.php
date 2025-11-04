<?php
include('../../conexao.php');


// Inserir novo cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {
    $nome = $_POST['nome'];
    $sql = "INSERT INTO clientes (nome) VALUES ('$nome')";
    mysqli_query($con, $sql);
    header("Location: clientes.php");
    exit;
}

// Buscar clientes
$result = mysqli_query($con, "SELECT * FROM clientes");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
</head>
<body>
    <h1>Clientes</h1>

    <form method="POST">
        <h2>Cadastro de um novo cliente</h2>
        <input type="text" name="nome" placeholder="Nome do cliente" required>
        <button type="submit">Salvar</button>
    </form>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Id</th>
                <th>Cliente</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nome'] ?></td>
                    <td>
                        <a href="editar_cliente.php?id=<?= $row['id'] ?>">Editar</a>
                        <a href="excluir_cliente.php?id=<?= $row['id'] ?>">Excluir</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
