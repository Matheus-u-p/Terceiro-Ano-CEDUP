<?php
session_start();
if (!isset($_SESSION['comments'])) {
    $_SESSION['comments'] = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['comment'])) {
    $_SESSION['comments'][] = htmlspecialchars($_POST['comment']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Comentários</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: auto;
            padding: 20px;
        }
        textarea {
            width: 100%;
            height: 80px;
            margin-bottom: 10px;
        }
        .comment-box {
            background: #f4f4f4;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h2>Deixe seu comentário</h2>
    <form method="POST">
        <textarea name="comment" placeholder="Digite seu comentário..."></textarea>
        <button type="submit">Enviar</button>
    </form>
    <h3>Comentários:</h3>
    <div>
        <?php foreach ($_SESSION['comments'] as $comment): ?>
            <div class="comment-box"> <?= $comment ?> </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
