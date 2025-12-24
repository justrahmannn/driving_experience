<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict'
    ]);
}

if (!isset($_SESSION['initialized'])) {
    $_SESSION['initialized'] = true;
    $_SESSION['created_at'] = time();
}

function setSuccessMessage($message)
{
    $_SESSION['success_message'] = $message;
}

function setErrorMessage($message)
{
    $_SESSION['error_message'] = $message;
}

function getSuccessMessage()
{
    if (isset($_SESSION['success_message'])) {
        $message = $_SESSION['success_message'];
        unset($_SESSION['success_message']);
        return $message;
    }
    return null;
}

function getErrorMessage()
{
    if (isset($_SESSION['error_message'])) {
        $message = $_SESSION['error_message'];
        unset($_SESSION['error_message']);
        return $message;
    }
    return null;
}

function anonymizeId($id)
{
    if (!isset($_SESSION['id_map'])) {
        $_SESSION['id_map'] = [];
    }

    if (!isset($_SESSION['id_map'][$id])) {
        $_SESSION['id_map'][$id] = bin2hex(random_bytes(8));
    }

    return $_SESSION['id_map'][$id];
}

function getOriginalId($code)
{
    if (!isset($_SESSION['id_map'])) {
        return null;
    }

    $flipped = array_flip($_SESSION['id_map']);
    return $flipped[$code] ?? null;
}
