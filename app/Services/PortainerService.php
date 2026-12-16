<?php

namespace App\Services;

use App\Actions\AuthenticatePortainer;
use App\Exceptions\PortainerException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class PortainerService
{
    protected string $jwt;
    protected int $endpointId;
    protected string $portainerUrl;

    public function __construct()
    {
        $auth = AuthenticatePortainer::execute();

        $this->jwt = $auth['jwt'];
        $this->endpointId = $auth['endpointId'];
        $this->portainerUrl = config('webapps.portainer.url');
    }

    /** Cria a stack e retorna o id dela no Portainer. */
    public function createStack(string $webappName, string $yaml): int
    {
        $response = $this->send('post', "/api/stacks/create/standalone/string?endpointId={$this->endpointId}", [
            'Name' => $webappName,
            'StackFileContent' => $yaml,
        ]);

        $id = $response->json('Id');
        if (! $id) {
            throw new PortainerException('O Portainer não retornou o id da stack criada.');
        }

        return $id;
    }

    public function updateStack(string $stackId, string $yaml): void
    {
        $this->send('put', "/api/stacks/{$stackId}?endpointId={$this->endpointId}", [
            'StackFileContent' => $yaml,
            'PullImage' => true,
        ]);
    }

    protected function send(string $method, string $path, array $payload): Response
    {
        try {
            $response = Http::withToken($this->jwt)->{$method}($this->portainerUrl . $path, $payload);
        } catch (ConnectionException $e) {
            throw new PortainerException("Não foi possível conectar ao Portainer: {$e->getMessage()}", previous: $e);
        }

        if ($response->failed()) {
            $detalhe = $response->json('details') ?? $response->json('message') ?? $response->body();
            throw new PortainerException("Erro do Portainer (HTTP {$response->status()}): {$detalhe}");
        }

        return $response;
    }
}
