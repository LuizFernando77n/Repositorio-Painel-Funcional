<?php

require_once "conexao.php";

// Buscar todos os projetos
$sql = "SELECT * FROM projetos ORDER BY data_envio DESC";

$resultado = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel de Projetos</title>

    <link rel="stylesheet" href="style/style.css">

</head>

<body>
    
<?php include "navbar.php"; ?>

<div class="container">

    <h1>Painel de Projetos</h1>

    <p>Projetos enviados para o repositório.</p>


    <?php if ($resultado && $resultado->num_rows > 0): ?>

        <?php while ($projeto = $resultado->fetch_assoc()): ?>

            <div class="projeto">

                <h2>
                    <?= htmlspecialchars($projeto['titulo']) ?>
                </h2>

                <p>
                    <strong>Descrição:</strong>
                    <?= htmlspecialchars($projeto['descricao']) ?>
                </p>

                <p>
                    <strong>Instrutor:</strong>
                    <?= htmlspecialchars($projeto['instrutor']) ?>
                </p>

                <p>
                    <strong>Curso:</strong>
                    <?= htmlspecialchars($projeto['curso']) ?>
                </p>

                <p>
                    <strong>Tipo:</strong>
                    <?= htmlspecialchars($projeto['tipo']) ?>
                </p>

                <p>
                    <strong>Data de envio:</strong>
                    <?= date("d/m/Y H:i", strtotime($projeto['data_envio'])) ?>
                </p>


                <?php if (!empty($projeto['url_arquivo'])): ?>

                    <a
                        href="<?= htmlspecialchars($projeto['url_arquivo']) ?>"
                        target="_blank"
                    >
                        Abrir arquivo
                    </a>

                <?php else: ?>

                    <p>
                        Arquivo não encontrado.
                    </p>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>
            Nenhum projeto foi enviado ainda.
        </p>

    <?php endif; ?>

</div>

</body>
</html>