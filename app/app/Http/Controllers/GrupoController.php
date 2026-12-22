<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GrupoController extends Controller
{
    public function index(Request $request): View
    {
        $grupos = $request->user()
            ->grupos()
            ->withCount('usuarios')
            ->orderBy('nombre')
            ->get();

        return view('grupos.index', compact('grupos'));
    }

    public function create(): View
    {
        return view('grupos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'max_integrantes' => 'nullable|integer|min:2|max:50',
        ]);

        // Si no lo rellenan, se queda el default de la BBDD (5)
        if (empty($validated['max_integrantes'])) {
            unset($validated['max_integrantes']);
        }

        DB::transaction(function () use ($validated, $request) {
            $grupo = Grupo::create($validated);
            $grupo->usuarios()->attach($request->user()->id, ['rol' => 'admin']);
        });

        return redirect()->route('grupos.index')
            ->with('success', 'Grupo creado correctamente.');
    }

    public function show(Request $request, Grupo $grupo): View
    {
        $this->comprobarRol($request, $grupo, false);

        $grupo->load(['usuarios' => fn ($query) => $query->orderBy('name')]);

        return view('grupos.show', compact('grupo'));
    }

    public function edit(Request $request, Grupo $grupo): View
    {
        $this->comprobarRol($request, $grupo, true);

        return view('grupos.edit', compact('grupo'));
    }

    public function update(Request $request, Grupo $grupo): RedirectResponse
    {
        $this->comprobarRol($request, $grupo, true);

        // El máximo no puede ser menor que los integrantes que ya hay
        $minimo = max($grupo->usuarios()->count(), 2);

        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'max_integrantes' => 'required|integer|min:'.$minimo.'|max:50',
        ]);

        $grupo->update($validated);

        return redirect()->route('grupos.index')
            ->with('success', 'Grupo actualizado correctamente.');
    }

    public function destroy(Request $request, Grupo $grupo): RedirectResponse
    {
        $this->comprobarRol($request, $grupo, true);

        $grupo->delete();

        return redirect()->route('grupos.index')
            ->with('success', 'Grupo eliminado correctamente.');
    }

    // 403 si no eres miembro del grupo, o si no eres admin cuando se exige
    private function comprobarRol(Request $request, Grupo $grupo, bool $soloAdmin): void
    {
        $miembro = $grupo->usuarios()
            ->where('usuarios.id', $request->user()->id)
            ->first();

        abort_if($miembro === null, 403, 'No perteneces a este grupo.');

        if ($soloAdmin) {
            abort_if($miembro->pivot->rol !== 'admin', 403, 'Solo un admin puede hacer esto.');
        }
    }
}