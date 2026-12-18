<?php

namespace App\Http\Controllers;

use App\Models\AppDatabase;
use App\Models\Bucket;
use App\Models\DockerImage;
use App\Models\Webapp;
use Illuminate\Support\Facades\Gate;

class IndexController extends Controller
{
    // Página inicial pública (tem o link de login): o resumo só é montado para admin.
    public function index()
    {
        $resumo = null;

        if (Gate::allows('admin')) {
            $resumo = [
                'apps' => Webapp::count(),
                'publicados' => Webapp::whereNotNull('stack')->count(),
                'bancos' => AppDatabase::count(),
                'buckets' => Bucket::count(),
                'imagens' => DockerImage::count(),
                'recentes' => Webapp::with('dockerImage')->latest()->take(5)->get(),
            ];
        }

        return view('index', ['resumo' => $resumo]);
    }
}
