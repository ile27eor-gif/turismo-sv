<?php

namespace App\Models;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class DestinoModel
{
    private string $dataPath;

    public function __construct(?string $dataPath = null)
    {
        $this->dataPath = $dataPath ?? storage_path('app/data/destinos.json');
    }

    public function obtenerTodos(): Collection
    {
        if (!File::exists($this->dataPath)) {
            return collect();
        }

        $contenido = File::get($this->dataPath);
        $datos = json_decode($contenido, true);

        if (!is_array($datos)) {
            return collect();
        }

        return collect($datos);
    }

    public function buscarPorSlug(string $slug): ?array
    {
        return $this->obtenerTodos()->firstWhere('slug', $slug);
    }

    public function obtenerDepartamentos(): Collection
    {
        return $this->obtenerTodos()
            ->pluck('departamento')
            ->filter()
            ->unique()
            ->sort()
            ->values();
    }
}