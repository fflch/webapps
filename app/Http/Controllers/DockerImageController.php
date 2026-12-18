<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Http\Requests\DockerImageRequest;
use App\Http\Requests\DockerImageUpdateRequest;
use App\Models\DockerImage;

class DockerImageController extends Controller
{

    public function index()
    {
        Gate::authorize('admin');

        return view('dockerimages.index', [
            'docker_images' => DockerImage::withCount(['imageVariables', 'apps'])->orderBy('name')->get(),
        ]);
    }

    public function show(DockerImage $dockerimage)
    {
        Gate::authorize('admin');

        $dockerimage->load(['imageVariables', 'apps']);

        return view('dockerimages.show', [
            'docker_image' => $dockerimage
        ]);
    }

    public function create()
    {
        Gate::authorize('admin');

        return view('dockerimages.create');
    }

    public function store(DockerImageRequest $request)
    {
        Gate::authorize('admin');

        DockerImage::create($request->validated());
        return redirect()->route('dockerimages.index');
    }

    public function edit(DockerImage $dockerimage)
    {
        Gate::authorize('admin');

        return view('dockerimages.edit', [
            'docker_image' => $dockerimage
        ]);
    }

    public function update(DockerImageUpdateRequest $request, DockerImage $dockerimage)
    {
        Gate::authorize('admin');

        $dockerimage->update($request->validated());
        return redirect()->route('dockerimages.show', $dockerimage)
            ->with('alert-success', 'Imagem atualizada.');
    }

    public function destroy(DockerImage $dockerimage)
    {
        Gate::authorize('admin');

        try {
            $dockerimage->delete();
            return redirect()->route('dockerimages.index')
                             ->with('alert-success', 'Imagem excluída.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Erro específico de banco de dados (como chave estrangeira)
            return back()->with('alert-danger', 'Não é possível excluir esta imagem pois ela possui variáveis vinculadas.');
        } catch (\Exception $e) {
            return back()->withErrors('alert-danger','Falha ao excluir a imagem.');
        }
    }

    public function variables(DockerImage $dockerimage)
    {
        Gate::authorize('admin');

        return view(
            'dockerimages.editvariables',
            [
                'variables' => $dockerimage->imageVariables,
                'image' => $dockerimage
            ]
        );
    }

}
