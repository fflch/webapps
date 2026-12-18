<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Http\Requests\WebappRequest;
use App\Models\Webapp;
use App\Models\AppVariable;
use App\Models\DockerImage;
use App\Support\DatabaseDrivers;
use App\Actions\AddDominioAction;
use App\Actions\SuggestDatabaseName;
use Illuminate\Support\Facades\DB;
use App\Actions\StoreAppVariablesAction;

class WebappController extends Controller
{
    public function __construct(
        protected AddDominioAction $addDominioAction
    ) {}

    public function index()
    {
        Gate::authorize('admin');

        return view('webapps.index', [
            'webapps' => Webapp::with(['dockerImage', 'Bucket'])->withCount('appDatabases')->orderBy('name')->get(),
        ]);
    }

    public function show(Webapp $webapp)
    {
        Gate::authorize('admin');

        $webapp->load(['dockerImage', 'user', 'Bucket', 'appDatabases', 'appVariables']);

        return view('webapps.show', [
            'webapp' => $webapp
        ]);
    }

    public function create(Webapp $webapp)
    {
        Gate::authorize('admin');

        return view('webapps.create', [
            'webapp' => $webapp,
            'docker_images' =>DockerImage::all()
        ]);
    }

    public function edit(Webapp $webapp)
    {
        Gate::authorize('admin');

        return view('webapps.edit', [
            'webapp' => $webapp,
            'docker_images' =>DockerImage::all()
        ]);
    }

    public function update(WebappRequest $request, Webapp $webapp)
    {
        Gate::authorize('admin');

        $validated = $this->addDominioAction->execute($request->validated());

        DB::transaction(function () use ($webapp, $validated) {

            $webapp->update($validated);

            if ($webapp->wasChanged('image_id')) {
                AppVariable::where('app_id', $webapp->id)->delete();
                StoreAppVariablesAction::execute($webapp);
            }

        });

        return redirect()->route('webapps.show', $webapp)
            ->with('alert-success', 'App atualizado com sucesso.');
    }


    public function store(WebappRequest $request)
    {
        Gate::authorize('admin');

        $validated = $this->addDominioAction->execute($request->validated());

        $webapp = DB::transaction(function () use ($validated) {
            $webapp =  Webapp::create($validated);

            StoreAppVariablesAction::execute($webapp);

            return $webapp;
        });

        return redirect()->route('webapps.show', $webapp)
            ->with('alert-success', 'App criado com sucesso.');
    }

    public function databases(Webapp $webapp)
    {
        Gate::authorize('admin');

        $webapp->load('appDatabases');

        return view('webapps.databases', [
            'webapp' => $webapp,
            'drivers' => DatabaseDrivers::available(),
            'suggestedName' => SuggestDatabaseName::execute($webapp),
        ]);
    }

}
