<?php

namespace Tests\Feature;

use App\Models\AppDatabase;
use App\Models\AppVariable;
use App\Models\ImageVariable;
use App\Models\User;
use App\Models\Webapp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Symfony\Component\Yaml\Yaml;
use Tests\TestCase;

class PortainerTest extends TestCase
{
    use RefreshDatabase;

    private Webapp $webapp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);
        config(['webapps.portainer' => ['url' => 'http://portainer', 'username' => 'u', 'password' => 'p']]);

        $admin = User::factory()->create();
        $admin->criarPermissoesPadrao();
        $admin->givePermissionTo(Permission::findByName('admin', User::$hierarquiaNs));
        $this->actingAs($admin);

        DB::table('images')->insert(['id' => 1, 'name' => 'sites', 'path' => 'ghcr.io/fflch/sites']);
        $this->webapp = Webapp::create([
            'name' => 'meusite', 'dominio' => 'meusite.fflch.usp.br', 'justificativa' => 't',
            'version' => '2.1', 'user_id' => $admin->id, 'image_id' => 1,
        ]);

        config(['webapps.database_drivers.mariadb' => ['label' => 'MariaDB', 'host' => 'db.usp.br', 'port' => 3306]]);
        AppDatabase::create(['app_id' => $this->webapp->id, 'driver' => 'mariadb',
            'name' => 'meusite', 'username' => 'meusite', 'password' => 'segredo']);

        foreach (['APP_NAME' => 'Meu Site', 'DB_HOST' => '{{dbhost}}', 'DB_PASSWORD' => '{{dbpassword}}', 'VAZIA' => null] as $nome => $valor) {
            $var = ImageVariable::create(['name' => $nome, 'image_id' => 1]);
            $appVar = new AppVariable();
            $appVar->forceFill(['app_id' => $this->webapp->id, 'image_variable_id' => $var->id, 'value' => $valor])->save();
        }
    }

    private function fakePortainer(array $extra = []): void
    {
        Http::fake($extra + [
            'http://portainer/api/auth' => Http::response(['jwt' => 'token-jwt']),
            'http://portainer/api/endpoints' => Http::response([['Id' => 3]]),
            'http://portainer/api/stacks/create/*' => Http::response(['Id' => 42]),
            'http://portainer/api/stacks/*' => Http::response(['Id' => 42]),
        ]);
    }

    public function test_publica_app_e_guarda_id_da_stack(): void
    {
        $this->fakePortainer();

        $this->post(route('portainer.store', $this->webapp))
            ->assertRedirect(route('webapps.show', $this->webapp))
            ->assertSessionHas('alert-success');

        $this->assertSame('42', (string) $this->webapp->fresh()->stack);

        Http::assertSent(function (Request $r) {
            if (! str_contains($r->url(), '/api/stacks/create/standalone/string?endpointId=3')) {
                return false;
            }
            $compose = Yaml::parse($r['StackFileContent']);
            $app = $compose['services']['app'];

            return $r->method() === 'POST'
                && $r->header('Authorization')[0] === 'Bearer token-jwt'
                && $r['Name'] === 'meusite'
                && $app['image'] === 'ghcr.io/fflch/sites:2.1'
                && $app['environment']['APP_NAME'] === 'Meu Site'
                && $app['environment']['DB_HOST'] === 'db.usp.br'
                && $app['environment']['DB_PASSWORD'] === 'segredo';
        });
    }

    public function test_atualiza_stack_existente(): void
    {
        $this->fakePortainer();
        $this->webapp->update(['stack' => '42']);

        $this->put(route('portainer.update', $this->webapp))->assertSessionHas('alert-success');

        Http::assertSent(fn (Request $r) => $r->method() === 'PUT'
            && str_contains($r->url(), '/api/stacks/42?endpointId=3')
            && str_contains($r['StackFileContent'], 'ghcr.io/fflch/sites:2.1'));
    }

    public function test_erro_do_portainer_nao_marca_como_publicado(): void
    {
        $this->fakePortainer(['http://portainer/api/stacks/create/*' => Http::response(['message' => 'stack name already used'], 409)]);

        $this->post(route('portainer.store', $this->webapp))
            ->assertSessionHas('alert-danger', fn ($m) => str_contains($m, 'stack name already used'));

        $this->assertNull($this->webapp->fresh()->stack);
    }

    public function test_falha_de_autenticacao_e_portainer_fora_do_ar(): void
    {
        Http::fake(['http://portainer/api/auth' => Http::response(['message' => 'Invalid credentials'], 422)]);
        $this->post(route('portainer.store', $this->webapp))->assertSessionHas('alert-danger');

        Http::fake(['*' => Http::failedConnection()]);
        $this->post(route('portainer.store', $this->webapp))->assertSessionHas('alert-danger');

        $this->assertNull($this->webapp->fresh()->stack);
    }

    public function test_botao_da_tela_conforme_publicacao(): void
    {
        $this->get(route('webapps.show', $this->webapp))
            ->assertSee(route('portainer.store', $this->webapp))
            ->assertSee('Publicar aplicação');

        $this->webapp->update(['stack' => '42']);

        $this->get(route('webapps.show', $this->webapp))
            ->assertSee('Atualizar aplicação')
            ->assertDontSee('Publicar aplicação');
    }

    public function test_nao_publica_duas_vezes_nem_atualiza_sem_publicar(): void
    {
        $this->fakePortainer();

        $this->put(route('portainer.update', $this->webapp))->assertSessionHas('alert-warning');

        $this->webapp->update(['stack' => '42']);
        $this->post(route('portainer.store', $this->webapp))->assertSessionHas('alert-warning');

        Http::assertNothingSent();
    }
}
