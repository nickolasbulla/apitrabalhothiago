<?php
session_start();

$conn = new mysqli('localhost', 'apiuser', 'apipass', 'apiapp');
if ($conn->connect_error) die('Erro de conexão: ' . $conn->connect_error);

function requireAuth(): void
{
    if (empty($_SESSION['user_id']) || time() > ($_SESSION['expires'] ?? 0)) {
        session_unset();
        session_destroy();
        header('Location: login.php?expired=1');
        exit;
    }
}

function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function pageStart(string $title): void
{
?>
    <!DOCTYPE html>
    <html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <title><?= e($title) ?></title>
        <style>
            body {
                font-family: sans-serif;
                max-width: 860px;
                margin: 40px auto;
                padding: 0 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 16px;
            }

            th,
            td {
                border: 1px solid #ccc;
                padding: 8px;
                text-align: left;
            }

            input {
                padding: 6px;
                margin: 4px;
            }

            .btn {
                display: inline-block;
                padding: 6px 12px;
                text-decoration: none;
                background: #0070f3;
                color: #fff;
                border: none;
                cursor: pointer;
                border-radius: 4px;
            }

            .btn-r {
                background: #c00;
            }

            .err {
                color: red;
            }
        </style>
    </head>

    <body>
    <?php
}

function pageEnd(): void
{
    echo '</body></html>';
}
