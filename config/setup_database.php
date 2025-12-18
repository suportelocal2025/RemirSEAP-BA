<?php
/**
 * Database Setup Script - SAFE MODE
 * This script only creates tables and adds columns if they don't exist.
 * It will NOT delete any existing data.
 */

require_once __DIR__ . '/init.php';

echo "Iniciando configuração do banco de dados...\n";

try {
    ensureDatabaseReady();
    echo "Banco de dados configurado com sucesso!\n";
    echo "Usuários padrão:\n";
    echo "- Admin: admin@sisremir.ba.gov.br / admin123\n";
    echo "- Superintendente: super@sisremir.ba.gov.br / super123\n";
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
