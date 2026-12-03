<?php

namespace App\Services;

use App\Models\ImageVariable;
use Illuminate\Support\Facades\DB;
use App\Models\Webapp;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

class VariableService
{
    public function handleVariableStore(array $data)
    {
        return DB::transaction(function () use ($data) {
            $imageVariable = ImageVariable::create([
                'name' => $data['name'],
                'image_id' => $data['image_id']
            ]);

            $imageVariable->apps()->attach(
                Webapp::where('image_id', $data['image_id'])->pluck('id')
            );

            return $imageVariable;
        });

    }

    public function refreshAppVariables(Webapp $webapp)
    {
        return DB::transaction(function () use ($webapp) {
            $app = Webapp::whereKey($webapp->id)->lockForUpdate()->firstOrFail();

            $ids = ImageVariable::where('image_id', $app->image_id)->pluck('id');

            return $app->imageVariables()->syncWithoutDetaching($ids)['attached'];
        });
    }

    public function hasAllVariables(Webapp $webapp): bool
    {
        return ! $this->missingQuery($webapp)->exists();
    }

    public function getMissingVariables(Webapp $webapp): Collection
    {
        return $this->missingQuery($webapp)->get();
    }

    private function missingQuery(Webapp $webapp): Builder
    {
        return ImageVariable::where('image_id', $webapp->image_id)
            ->whereDoesntHave('apps', fn (Builder $q) => $q->whereKey($webapp->id));
    }

}
