<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MovementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:registrar movimiento', only: ['create', 'store']),
            new Middleware('permission:aprobar movimiento',   only: ['update']),
            new Middleware('role:admin',                      only: ['destroy']),
        ];
    }

    public function index()
    {
        $movements = Movement::with('user')->latest()->get();
        return view('movements.index', compact('movements'));
    }

    public function create()
    {
        return view('movements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'        => 'required|in:entrada,salida',
            'description' => 'nullable|string',
        ]);

        $movement = new Movement([
            'user_id'      => auth()->id(),
            'warehouse_id' => auth()->user()->warehouse_id,
            'type'         => $request->type,
            'description'  => $request->description,
            'approved'     => false,
        ]);

        // Punto 9 — usar Gate::authorize (can nativo) no lógica manual
        $this->authorize('registrar', $movement);

        $movement->save();

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento registrado correctamente.');
    }

    public function update(Request $request, Movement $movement)
    {
        // Punto 9 — Gate::authorize via can nativo
        $this->authorize('aprobar', $movement);

        $movement->update(['approved' => true]);

        return redirect()->route('movements.index')
            ->with('success', 'Movimiento aprobado.');
    }

    public function destroy(Movement $movement)
    {
        $movement->delete();
        return redirect()->route('movements.index');
    }

    public function show(Movement $movement) { return view('movements.index'); }
    public function edit(Movement $movement)  { return view('movements.index'); }
}