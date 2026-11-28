<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['bookmanager_token'])) {
    $_SESSION['bookmanager_token'] = bin2hex(random_bytes(32));
}

function h($valor): string
{
    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function csrfToken(): string
{
    return $_SESSION['bookmanager_token'];
}

function csrfValid(): bool
{
    return isset($_POST['_token'])
        && is_string($_POST['_token'])
        && hash_equals(
            $_SESSION['bookmanager_token'],
            $_POST['_token']
        );
}