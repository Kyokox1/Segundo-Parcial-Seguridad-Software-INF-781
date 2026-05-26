<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductController extends Controller implements HasMiddleware
{
    /**
     * Parte B — Atributos #[Middleware] a nivel de método.
     * En Laravel 13 se usa la interfaz HasMiddleware + método estático middleware().
     * NO se usa $this->middleware() en el constructor (eso era Laravel 9 y anterior).
     */
    public static function middleware(): array
    {
        return [
            // index y show: cualquier rol web con permiso 'ver productos'
            new Middleware('permission:ver productos', only: ['index', 'show']),

            // store: solo quien tenga 'crear productos'
            new Middleware('permission:crear productos', only: ['store']),

            // destroy: solo quien tenga 'eliminar productos'
            new Middleware('permission:eliminar productos', only: ['destroy']),

            // update: solo quien tenga 'editar productos'
            new Middleware('permission:editar productos', only: ['update', 'edit']),

            // create: role_or_permission — admin O quien tenga 'crear productos'
            // (demuestra role_or_permission a nivel de método, Parte B punto 7)
            new Middleware('role_or_permission:admin|crear productos', only: ['create']),
        ];
    }

    public function index()
    {
        return view('products.index');
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // Lógica de creación
        return redirect()->route('products.index');
    }

    public function show(string $id)
    {
        return view('products.show', compact('id'));
    }

    public function edit(string $id)
    {
        return view('products.edit', compact('id'));
    }

    public function update(Request $request, string $id)
    {
        return redirect()->route('products.index');
    }

    public function destroy(string $id)
    {
        return redirect()->route('products.index');
    }
}