<?php

namespace Tests\Feature;

use App\Actions\GetDbVariableValue;
use App\Actions\SuggestDatabaseName;
use App\Models\AppDatabase;
use App\Models\AppVariable;
use App\Models\User;
use App\Models\Webapp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AppDatabaseTest extends TestCase
{
    use RefreshDatabase;

    private Webapp $webapp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        config([
            'webapps.gwdb' => ['url' => 'http://gwdb', 'token' => 'segredo', 'timeout' => 5],
            'webapps.database_drivers' => [
                'mariadb' => ['label' => 'MariaDB / MySQL', 'host' => 'maria.usp.br', 'port' => 3306],
                'pgsql' => ['label' => 'PostgreSQL', 'host' => 'pg.usp.br', 'port' => 5433],
                'oracle' => ['label' => 'Oracle', 'host' => null, 'port' => 1521],
            ],
        ]);

        $admin = User::factory()->create();
        $admin->criarPermissoesPadrao();
        $admin->givePermissionTo(Permission::findByName('admin', User::$hierarquiaNs));
        $this->actingAs($admin);

        DB::table('images')->insert(['id' => 1, 'name' => 'img', 'path' => 'ghcr.io/x/img']);
        $this->webapp = Webapp::create([
            'name' => 'meusite',
            'dominio' => 'meusite.fflch.usp.br',
            'justificativa' => 'teste',
            'version' => '1',
            'user_id' => $admin->id,
            'image_id' => 1,
        ]);
    }

    private function database(string $name, string $driver = 'mariadb', string $password = 'x'): AppDatabase
    {
        return AppDatabase::create(['app_id' => $this->webapp->id, 'driver' => $driver,
            'name' => $name, 'username' => $name, 'password' => $password]);
    }

    public function test_cria_banco_no_tipo_escolhido_e_guarda_credenciais(): void
    {
        Http::fake(['http://gwdb' => Http::response(['sucesso' => true, 'senha' => 'senhaGerada123'])]);

        $this->post(route('appdatabases.store', $this->webapp), [
            'name' => 'meusite', 'driver' => 'pgsql',
        ])->assertRedirect();

        Http::assertSent(fn (Request $r) => $r->url() === 'http://gwdb'
            && $r->header('X-Token')[0] === 'segredo'
            && $r['action'] === 'criar_database_usuario_privilegio'
            && $r['nome'] === 'meusite'
            && $r['driver'] === 'pgsql');

        $db = AppDatabase::sole();
        $this->assertSame('pgsql', $db->driver);
        $this->assertSame('meusite', $db->username);
        // senha gravada em texto puro
        $this->assertSame('senhaGerada123', DB::table('app_databases')->value('password'));
        // host e porta vêm do .env/config
        $this->assertSame('pg.usp.br', $db->host());
        $this->assertSame(5433, $db->port());
    }

    public function test_app_pode_ter_bancos_em_tipos_diferentes(): void
    {
        Http::fake(['*' => Http::response(['sucesso' => true, 'senha' => 'x'])]);

        foreach (['mariadb', 'pgsql'] as $driver) {
            $this->post(route('appdatabases.store', $this->webapp), [
                'name' => 'meusite', 'driver' => $driver,
            ])->assertSessionHasNoErrors();
        }

        $this->assertSame(2, $this->webapp->appDatabases()->count());
    }

    public function test_so_aceita_tipos_configurados(): void
    {
        Http::fake();

        foreach (['oracle', 'tipo_inexistente', ''] as $driver) {
            $this->post(route('appdatabases.store', $this->webapp), [
                'name' => 'meusite', 'driver' => $driver,
            ])->assertSessionHasErrors('driver');
        }

        // Oracle sem host no .env não aparece no formulário
        $this->get(route('webapps.databases', $this->webapp))
            ->assertSee('value="pgsql"', false)
            ->assertSee('title="pg.usp.br:5433"', false)
            ->assertDontSee('value="oracle"', false);

        Http::assertNothingSent();
    }

    public function test_sem_tipos_configurados_mostra_aviso(): void
    {
        config(['webapps.database_drivers.mariadb.host' => null, 'webapps.database_drivers.pgsql.host' => null]);

        $this->get(route('webapps.databases', $this->webapp))
            ->assertSee('Nenhum servidor de banco configurado')
            ->assertDontSee('<select', false);
    }

    public function test_erro_do_gwdb_nao_grava_nada(): void
    {
        Http::fake(['*' => Http::response(['sucesso' => false, 'mensagem' => 'Database ja existe'])]);

        $this->post(route('appdatabases.store', $this->webapp), [
            'name' => 'meusite', 'driver' => 'mariadb',
        ])->assertSessionHas('alert-danger', fn ($msg) => str_contains($msg, 'Database ja existe'));

        $this->assertSame(0, AppDatabase::count());
    }

    public function test_gwdb_fora_do_ar_ou_sem_url_mostra_erro(): void
    {
        Http::fake(['*' => Http::failedConnection()]);
        $this->post(route('appdatabases.store', $this->webapp), ['name' => 'meusite', 'driver' => 'mariadb'])
            ->assertSessionHas('alert-danger');

        config(['webapps.gwdb.url' => null]);
        $this->post(route('appdatabases.store', $this->webapp), ['name' => 'meusite', 'driver' => 'mariadb'])
            ->assertSessionHas('alert-danger', fn ($msg) => str_contains($msg, 'GWDB_URL'));

        $this->assertSame(0, AppDatabase::count());
    }

    public function test_valida_nome_e_unicidade_por_tipo(): void
    {
        Http::fake();
        $this->database('usado');

        foreach (['1comeca_com_numero', 'tem-hifen', str_repeat('a', 33), 'usado'] as $nome) {
            $this->post(route('appdatabases.store', $this->webapp), [
                'name' => $nome, 'driver' => 'mariadb',
            ])->assertSessionHasErrors('name');
        }

        Http::assertNothingSent();
    }

    public function test_troca_senha(): void
    {
        $db = $this->database('meusite', 'pgsql', 'antiga');
        Http::fake(['*' => Http::response(['sucesso' => true, 'senha' => 'nova'])]);

        $this->put(route('appdatabases.password', $db))->assertRedirect(route('appdatabases.show', $db));

        Http::assertSent(fn (Request $r) => $r['action'] === 'trocar_senha' && $r['nome'] === 'meusite' && $r['driver'] === 'pgsql');
        $this->assertSame('nova', $db->fresh()->password);
    }

    public function test_tela_de_acesso_mostra_host_e_porta_do_config(): void
    {
        $db = $this->database('meusite', 'pgsql', 'senha123');

        $this->get(route('appdatabases.show', $db))
            ->assertSee('value="PostgreSQL"', false)
            ->assertSee('value="pg.usp.br"', false)
            ->assertSee('value="5433"', false)
            ->assertSee('value="senha123"', false);
    }

    public function test_marcadores_de_banco_nas_variaveis(): void
    {
        $this->database('principal', 'mariadb', 'p1');
        $this->database('relatorios', 'pgsql', 'p2');

        $var = new AppVariable();
        $var->app_id = $this->webapp->id;

        $esperado = [
            '{{dbhost}}' => 'maria.usp.br',
            '{{dbname}}' => 'principal',
            '{{dbpassword}}' => 'p1',
            '{{dbdriver}}' => 'mariadb',
            '{{dbhost:relatorios}}' => 'pg.usp.br',
            '{{dbport:relatorios}}' => '5433',
            '{{dbpassword:relatorios}}' => 'p2',
            '{{dbname:naoexiste}}' => '',
        ];

        foreach ($esperado as $marcador => $valor) {
            $var->value = $marcador;
            $this->assertSame($valor, GetDbVariableValue::execute($var), $marcador);
        }
    }

    public function test_somente_admin_acessa(): void
    {
        $db = $this->database('a');
        Http::fake();

        $naoAdmin = User::factory()->create();
        $naoAdmin->givePermissionTo(Permission::findByName('user', User::$hierarquiaNs));

        foreach ([$naoAdmin, null] as $usuario) {
            if ($usuario) {
                $this->actingAs($usuario);
            } else {
                auth()->logout();
            }

            $this->get(route('appdatabases.show', $db))->assertForbidden();
            $this->get(route('webapps.databases', $this->webapp))->assertForbidden();
            $this->get(route('webapps.index'))->assertForbidden();
            // FormRequest barra antes da validação
            $this->post(route('appdatabases.store', $this->webapp), ['name' => '1invalido'])->assertForbidden();
            $this->put(route('appdatabases.password', $db))->assertForbidden();
        }

        $this->get('/')->assertOk();
        Http::assertNothingSent();
    }

    public function test_sugere_nome_livre_para_o_proximo_banco(): void
    {
        $sugestao = fn () => $this->get(route('webapps.databases', $this->webapp))->viewData('suggestedName');

        $this->assertSame('meusite', $sugestao());

        $this->database('meusite', 'mariadb');
        $this->assertSame('meusite_2', $sugestao());

        $this->database('meusite_2', 'pgsql');
        $this->assertSame('meusite_3', $sugestao());

        $this->get(route('webapps.databases', $this->webapp))
            ->assertSee('value="meusite_3"', false)
            ->assertSee('pode ser alterado');
    }

    public function test_sugestao_respeita_regras_do_gwdb(): void
    {
        foreach ([
            'meu-site.novo' => 'meu_site_novo',
            '2026site' => 'db_2026site',
            str_repeat('a', 40) => str_repeat('a', 32),
        ] as $nomeApp => $esperado) {
            $this->webapp->name = $nomeApp;
            $this->assertSame($esperado, SuggestDatabaseName::execute($this->webapp), $nomeApp);
        }

        // nome longo já usado: o sufixo cabe nos 32 caracteres
        $this->database(str_repeat('a', 32));
        $this->assertSame(str_repeat('a', 30) . '_2', SuggestDatabaseName::execute($this->webapp));
    }
}
