<?php

function v_trim(?string $s): string
{
    return trim((string)$s);
}

function v_email(string $email): bool
{
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function v_required(string $value): bool
{
    return v_trim($value) !== '';
}

function v_money(string $value): bool
{
    return preg_match('/^\d+(\.\d{1,2})?$/', $value) === 1;
}

function v_int(string $value): bool
{
    return preg_match('/^-?\d+$/', $value) === 1;
}

function json_out(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

