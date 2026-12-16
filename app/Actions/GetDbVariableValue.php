<?php

namespace App\Actions;

use App\Models\AppVariable;

/**
 * Resolve marcadores de banco usados como valor de variável de ambiente:
 * {{dbhost}}, {{dbport}}, {{dbname}}, {{dbuser}}, {{dbpassword}}, {{dbdriver}}.
 *
 * Quando a aplicação tem mais de um banco, o banco pode ser escolhido pelo
 * nome: {{dbpassword:nome_do_banco}}. Sem nome, usa o primeiro banco criado.
 */
class GetDbVariableValue
{
    public static function execute(AppVariable $variable): string
    {
        [$campo, $nome] = array_pad(explode(':', trim($variable->value, '{} '), 2), 2, null);

        $databases = $variable->app->appDatabases()->orderBy('id')->get();
        $database = $nome ? $databases->firstWhere('name', trim($nome)) : $databases->first();

        if (! $database) {
            return '';
        }

        return (string) match (trim($campo)) {
            'dbhost' => $database->host(),
            'dbport' => $database->port(),
            'dbdriver' => $database->driver,
            'dbname' => $database->name,
            'dbuser' => $database->username,
            'dbpassword' => $database->password,
            default => '',
        };
    }
}
