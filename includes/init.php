<?php

// Carregado no Início de todas as Páginas
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/funcoes.php';

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'lax',
    'use_strict_mode' => true,
]);

//conexão PDO com Banco de Dados
$pdo = conectar();
