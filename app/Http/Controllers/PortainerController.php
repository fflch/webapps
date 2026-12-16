<?php

namespace App\Http\Controllers;

use App\Actions\GenerateComposeYml;
use App\Exceptions\PortainerException;
use App\Models\Webapp;
use App\Services\PortainerService;
use Illuminate\Support\Facades\Gate;

class PortainerController extends Controller
{
    /** Publica o app: cria a stack no Portainer. */
    public function store(Webapp $webapp)
    {
        Gate::authorize('admin');

        if ($webapp->stack) {
            return back()->with('alert-warning', 'Este app já foi publicado.');
        }

        try {
            $composeYml = GenerateComposeYml::execute($webapp->dockerImage, $webapp);
            $webapp->stack = (new PortainerService())->createStack($webapp->name, $composeYml);
        } catch (PortainerException $e) {
            return back()->with('alert-danger', "Erro ao publicar a aplicação: {$e->getMessage()}");
        }

        $webapp->save();

        return redirect()->route('webapps.show', $webapp)
            ->with('alert-success', 'Aplicação publicada.');
    }

    /** Atualiza a stack do app com o compose atual (imagem, versão e variáveis). */
    public function update(Webapp $webapp)
    {
        Gate::authorize('admin');

        if (! $webapp->stack) {
            return back()->with('alert-warning', 'Este app ainda não foi publicado.');
        }

        try {
            $composeYml = GenerateComposeYml::execute($webapp->dockerImage, $webapp);
            (new PortainerService())->updateStack($webapp->stack, $composeYml);
        } catch (PortainerException $e) {
            return back()->with('alert-danger', "Erro ao atualizar a aplicação: {$e->getMessage()}");
        }

        return redirect()->route('webapps.show', $webapp)
            ->with('alert-success', 'Aplicação atualizada.');
    }
}
