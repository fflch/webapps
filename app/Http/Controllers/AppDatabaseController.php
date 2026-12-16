<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Exceptions\GwdbException;
use App\Http\Requests\AppDatabaseRequest;
use App\Models\AppDatabase;
use App\Models\Webapp;
use App\Services\GwdbService;
use Throwable;

class AppDatabaseController extends Controller
{
    public function store(AppDatabaseRequest $request, Webapp $webapp)
    {
        Gate::authorize('admin');

        $dados = $request->validated();
        $servidor = AppDatabase::make(['driver' => $dados['driver']])->driverLabel();

        try {
            $senha = (new GwdbService($dados['driver']))->criarDatabaseUsuarioPrivilegio($dados['name']);
        } catch (GwdbException $e) {
            return back()->withInput()
                ->with('alert-danger', "Erro ao criar o banco no servidor {$servidor}: {$e->getMessage()}");
        }

        try {
            $database = AppDatabase::create([
                'app_id' => $webapp->id,
                'driver' => $dados['driver'],
                'name' => $dados['name'],
                'username' => $dados['name'],
                'password' => $senha,
            ]);
        } catch (Throwable $e) {
            report($e);
            // o gwdb não tem ação para apagar o banco, então ele fica órfão no servidor
            return back()->withInput()->with('alert-danger',
                "O banco {$dados['name']} foi criado no servidor {$servidor}, mas não foi possível salvá-lo no sistema. "
                . 'Verifique o banco órfão no servidor. Erro: ' . $e->getMessage());
        }

        return redirect()->route('appdatabases.show', $database)
            ->with('alert-success', 'Banco de dados criado.');
    }

    public function show(AppDatabase $appdatabase)
    {
        Gate::authorize('admin');

        $appdatabase->load('App');

        return view('appdatabases.show', [
            'database' => $appdatabase,
        ]);
    }

    public function updatePassword(AppDatabase $appdatabase)
    {
        Gate::authorize('admin');

        try {
            $senha = (new GwdbService($appdatabase->driver))->trocarSenha($appdatabase->username);
        } catch (GwdbException $e) {
            return back()->with('alert-danger', "Erro ao trocar a senha: {$e->getMessage()}");
        }

        try {
            $appdatabase->update(['password' => $senha]);
        } catch (Throwable $e) {
            report($e);
            // a senha já foi trocada no servidor: mostra para não perder o acesso
            return back()->with('alert-danger',
                "A senha foi trocada no servidor, mas não foi possível salvá-la no sistema. Nova senha: {$senha}");
        }

        return redirect()->route('appdatabases.show', $appdatabase)
            ->with('alert-success', 'Senha alterada. Atualize a aplicação para que ela use a nova senha.');
    }
}
