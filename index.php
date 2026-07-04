<?php
// Configuration de la base de données
[span_16](start_span)define('DB_USER', 'root');[span_16](end_span)
[span_17](start_span)define('DB_PASS', '');[span_17](end_span)
[span_18](start_span)define('DB_NAME', 'todolist');[span_18](end_span)
[span_19](start_span)define('DB_HOST', '127.0.0.1');[span_19](end_span)
[span_20](start_span)define('DB_PORT', '3306');[span_20](end_span)

// Variable globale qui contiendra les tâches
[span_21](start_span)$taches = [];[span_21](end_span)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>