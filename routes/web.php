<?php

use App\Http\Controllers\DockerImageController;
use App\Http\Controllers\WebappController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PortainerController;
use App\Http\Controllers\BucketController;
use App\Http\Controllers\ImageVariableController;
use App\Http\Controllers\AppVariableController;
use App\Http\Controllers\AppDatabaseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);

Route::resource('webapps', WebappController::class)->except('destroy');
# Rotas adicionais para o webapp
Route::prefix('webapps')->group(function() {
    Route::get('/{webapp}/databases', [WebappController::class, 'databases'])->name('webapps.databases');
});

Route::resource('appVariable', AppVariableController::class)->only(['update']);
Route::get('appVariable/{webapp}', [AppVariableController::class, 'show'])->name('appVariable.show');
Route::get('appVariable/{webapp}/refresh', [AppVariableController::class, 'refresh'])->name('appVariable.refresh');

Route::resource('dockerimages', DockerImageController::class);
Route::get('dockerimages/{dockerimage}/variables', [DockerImageController::class, 'variables'])->name('dockerimages.variables');

Route::resource('imageVariable', ImageVariableController::class)->only(['store', 'destroy']);

Route::post('webapps/{webapp}/databases', [AppDatabaseController::class, 'store'])->name('appdatabases.store');
Route::get('appdatabases/{appdatabase}', [AppDatabaseController::class, 'show'])->name('appdatabases.show');
Route::put('appdatabases/{appdatabase}/password', [AppDatabaseController::class, 'updatePassword'])->name('appdatabases.password');

Route::post('/bucket/{webapp}', [BucketController::class, 'store'])->name('bucket.store');

Route::prefix('portainer')->group(function() {
    Route::post('/{webapp}', [PortainerController::class, 'store'])->name('portainer.store');
    Route::put('/{webapp}', [PortainerController::class, 'update'])->name('portainer.update');
});
