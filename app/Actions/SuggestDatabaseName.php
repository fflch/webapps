<?php

namespace App\Actions;

use App\Models\AppDatabase;
use App\Models\Webapp;

/**
 * Sugere um nome de banco livre para o app, a partir do nome do app:
 * "meusite", depois "meusite_2", "meusite_3"...
 *
 * Segue as regras do gwdb (começa com letra; só letras, números e _;
 * até 32 caracteres, limite de usuário no MariaDB) e evita nomes já
 * cadastrados no painel em qualquer servidor.
 */
class SuggestDatabaseName
{
    private const MAX = 32;

    public static function execute(Webapp $webapp): string
    {
        $base = strtolower(preg_replace('/[^a-zA-Z0-9_]+/', '_', $webapp->name));
        $base = trim($base, '_');

        if (! preg_match('/^[a-z]/', $base)) {
            $base = 'db_' . $base;
        }

        $base = rtrim(substr($base, 0, self::MAX), '_');

        $usados = AppDatabase::where('name', 'like', "{$base}%")->pluck('name')->flip();

        $nome = $base;
        for ($i = 2; $usados->has($nome); $i++) {
            $sufixo = "_{$i}";
            $nome = substr($base, 0, self::MAX - strlen($sufixo)) . $sufixo;
        }

        return $nome;
    }
}
