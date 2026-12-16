<?php

return [
    'admins' => env('SENHAUNICA_ADMINS'),
    'token' => env('GITHUB_TOKEN'),
    's3_admin_token' => env('S3_ADMIN_TOKEN'),
    's3_admin_url' => env('S3_ADMIN_URL'),

    /*
     * gwdb (https://github.com/fflch/gwdb): cria bancos e usuários nos
     * servidores de banco. Uma instância administra um servidor de cada tipo.
     */
    'gwdb' => [
        'url' => env('GWDB_URL'),
        'token' => env('GWDB_TOKEN'),
        'timeout' => env('GWDB_TIMEOUT', 15),
    ],

    /*
     * Tipos de banco. A chave é enviada ao gwdb no campo "driver".
     * host/port são o endereço que as APLICAÇÕES usam para conectar no
     * servidor; o gwdb tem a própria configuração de acesso a ele.
     * Um tipo só fica disponível quando o host dele está definido no .env.
     * Para um novo tipo: driver no gwdb + uma entrada aqui + variáveis no .env.
     */
    'database_drivers' => [
        'mariadb' => [
            'label' => 'MariaDB / MySQL',
            'host' => env('GWDB_MARIADB_HOST'),
            'port' => (int) env('GWDB_MARIADB_PORT', 3306),
        ],
        'pgsql' => [
            'label' => 'PostgreSQL',
            'host' => env('GWDB_PGSQL_HOST'),
            'port' => (int) env('GWDB_PGSQL_PORT', 5432),
        ],
        'oracle' => [
            'label' => 'Oracle',
            'host' => env('GWDB_ORACLE_HOST'),
            'port' => (int) env('GWDB_ORACLE_PORT', 1521),
        ],
    ],

    'portainer' => [
        'url' => env('PORTAINER_URL'),
        'username' => env('PORTAINER_USERNAME'),
        'password' => env('PORTAINER_PASSWORD'),
    ],
];
