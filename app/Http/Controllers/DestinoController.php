<?php

namespace App\Http\Controllers;

use App\Models\DestinoModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinoController extends Controller
{
    public function __construct(private readonly DestinoModel $destinoModel)
    {
    }

    public function index(Request $request): View
    {
        $departamentoSeleccionado = $request->query('departamento');
        $destinos = $this->destinoModel->obtenerTodos();

        if (!empty($departamentoSeleccionado)) {
            $destinos = $destinos->where('departamento', $departamentoSeleccionado)->values();
        }

        return view('destinos.index', [
            'destinos' => $destinos,
            'departamentos' => $this->destinoModel->obtenerDepartamentos(),
            'departamentoSeleccionado' => $departamentoSeleccionado,
        ]);
    }

    public function show(string $slug): View
    {
        $destino = $this->destinoModel->buscarPorSlug($slug);

        abort_if($destino === null, 404, 'Destino turístico no encontrado.');

        return view('destinos.show', [
            'destino' => $destino,
        ]);
    }

    public function contactoForm(Request $request): View
    {
        $destinoPreseleccionado = $request->query('destino');

        return view('destinos.contacto', [
            'destinos' => $this->destinoModel->obtenerTodos(),
            'destinoPreseleccionado' => $destinoPreseleccionado,
        ]);
    }

    public function enviarContacto(Request $request): RedirectResponse
    {
        $validado = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'email', 'max:150'],
            'destino' => ['nullable', 'string', 'max:150'],
            'mensaje' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        return redirect()
            ->route('contacto.form', ['destino' => $validado['destino'] ?? null])
            ->with('mensaje_enviado', 'Tu solicitud de información fue recibida correctamente para ' . ($validado['destino'] ?: 'nuestros destinos en El Salvador') . '.');
    }
}