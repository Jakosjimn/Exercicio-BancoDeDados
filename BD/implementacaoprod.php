<?php

    require_once 'configprod.php';
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" ) {

        $nome = $_POST["nome"];
        $descricao = $_POST["descricao"];
        $preco = $_POST["preco"];
        $quantidade = $_POST["quantidade"];
        if (!empty($nome)) {

            $sql = "INSERT INTO produtos (nome, descricao, preco, quantidade)
                    VALUES (:nome, :descricao, :preco, :quantidade)";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(":nome", $nome);
            $stmt->bindParam(":descricao", $descricao);
            $stmt->bindParam(":preco", $preco);
            $stmt->bindParam(":quantidade", $quantidade);

            if ($stmt->execute()) {
                $mensagem = "Produto cadastrado com sucesso!";
            } else {
                $mensagem = "Erro ao cadastrar produto.";
            }
        } else {
            $mensagem = "O campo nome é obrigatório!";
        }
    } if ($_SERVER["REQUEST_METHOD"] == "POST" ) {

    } else {
        $mensagem = "O campo nome é obrigatório!";
    }
    $sql = "SELECT * FROM produtos ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Page</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="form-container">
        <h2>Cadastro de Produto</h2>
        <?php
        if (isset($mensagem)) {
            echo "<p>$mensagem</p>";
        }
        ?>
        <form method="POST" action="">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="descricao">Descrição:</label>
            <input type="text" id="descricao" name="descricao" required>

            <label for="preco">Preço:</label>
            <input type="number" step="0.01" id="preco" name="preco" required>

            <label for="quantidade">Quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" required>

            <input type="submit" value="Cadastrar Produto">
        </form>
    </div>
<?php if (isset($mensagem)) { ?>
        <div class="mensagem"><?= $mensagem ?></div>
    <?php }?>

    <?php if (!empty($produtos)) { ?>
    <div class="table-container">
        <h2>Lista de Produtos</h2>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Quantidade</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($produto['id']); ?></td>
                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                    <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                    <td><?php echo htmlspecialchars($produto['preco']); ?></td>
                    <td><?php echo htmlspecialchars($produto['quantidade']); ?></td>
                </tr>
            <?php endforeach; } ?>
            </tbody>
            
        </table>
    </div>
</body>
</html>