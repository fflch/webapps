<?php

namespace App\Services;

use App\Exceptions\GwdbException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Cliente da API do gwdb (https://github.com/fflch/gwdb).
 *
 * Toda requisição é um POST com {"action", "nome", "driver"} e o header
 * X-Token. Erros vêm como HTTP 200 com {"sucesso": false, "mensagem"}, e
 * são convertidos aqui em GwdbException.
 */
class GwdbService
{
    protected string $url;
    protected string $token;

    /** @param string $driver chave de config('webapps.database_drivers') */
    public function __construct(protected string $driver)
    {
        $this->url = (string) config('webapps.gwdb.url');
        $this->token = (string) config('webapps.gwdb.token');

        if ($this->url === '') {
            throw new GwdbException('GWDB_URL não configurada.');
        }
    }

    /** @return string[] */
    public function listarDatabases(): array
    {
        return $this->lista('listar_databases');
    }

    /** @return string[] */
    public function listarUsuarios(): array
    {
        return $this->lista('listar_usuarios');
    }

    /**
     * Cria database e usuário com o mesmo nome e dá ao usuário acesso total
     * à database. Retorna a senha gerada pelo gwdb.
     */
    public function criarDatabaseUsuarioPrivilegio(string $nome): string
    {
        return $this->senha($this->request('criar_database_usuario_privilegio', $nome));
    }

    /** Gera uma nova senha para o usuário e a retorna. */
    public function trocarSenha(string $nome): string
    {
        return $this->senha($this->request('trocar_senha', $nome));
    }

    protected function lista(string $action): array
    {
        $resposta = $this->request($action);

        if (! array_is_list($resposta)) {
            throw new GwdbException('Resposta inesperada do gwdb para ' . $action);
        }

        return $resposta;
    }

    protected function senha(array $resposta): string
    {
        if (empty($resposta['senha'])) {
            throw new GwdbException('O gwdb não retornou a senha do usuário.');
        }

        return $resposta['senha'];
    }

    protected function request(string $action, ?string $nome = null): array
    {
        $payload = ['action' => $action, 'driver' => $this->driver];
        if ($nome !== null) {
            $payload['nome'] = $nome;
        }

        try {
            $response = Http::withHeaders(['X-Token' => $this->token])
                ->acceptJson()
                ->timeout(config('webapps.gwdb.timeout'))
                ->post($this->url, $payload);
        } catch (ConnectionException $e) {
            throw new GwdbException("Não foi possível conectar ao gwdb: {$e->getMessage()}", previous: $e);
        }

        $json = $response->json();

        if ($response->failed() || ! is_array($json)) {
            throw new GwdbException("Erro no gwdb (HTTP {$response->status()}).");
        }

        if (($json['sucesso'] ?? null) === false) {
            throw new GwdbException($json['mensagem'] ?? 'Erro desconhecido no gwdb.');
        }

        if (isset($json['error'])) {
            throw new GwdbException("gwdb recusou a requisição: {$json['error']}");
        }

        return $json;
    }
}
