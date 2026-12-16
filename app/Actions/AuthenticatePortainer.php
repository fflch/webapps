<?php

namespace App\Actions;

use App\Exceptions\PortainerException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class AuthenticatePortainer
{
    /**
     * @return array{jwt: string, endpointId: int}
     */
    public static function execute(): array
    {
        $config = config('webapps.portainer');

        if (empty($config['url'])) {
            throw new PortainerException('PORTAINER_URL não configurada.');
        }

        try {
            $auth = Http::post("{$config['url']}/api/auth", [
                'username' => $config['username'],
                'password' => $config['password'],
            ]);

            $jwt = $auth->json('jwt');
            if ($auth->failed() || ! $jwt) {
                throw new PortainerException("Falha na autenticação no Portainer (HTTP {$auth->status()}).");
            }

            $endpoints = Http::withToken($jwt)->get("{$config['url']}/api/endpoints");
        } catch (ConnectionException $e) {
            throw new PortainerException("Não foi possível conectar ao Portainer: {$e->getMessage()}", previous: $e);
        }

        $endpointId = $endpoints->json('0.Id');
        if ($endpoints->failed() || ! $endpointId) {
            throw new PortainerException('Nenhum environment (endpoint) encontrado no Portainer.');
        }

        return [
            'jwt' => $jwt,
            'endpointId' => $endpointId,
        ];
    }
}
