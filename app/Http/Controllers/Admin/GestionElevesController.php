<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GestionElevesController extends Controller
{
    public function index()
    {
        $eleves = User::where('role', 'eleve')->with('notes')->get();
        return view('admin.eleves.index', compact('eleves'));
    }

    public function create()
    {
        return view('admin.eleves.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'classe' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'eleve',
            'classe' => $request->classe,
        ]);

        return redirect()->route('admin.eleves')->with('success', 'Élève ajouté avec succès');
    }

    public function edit($id)
    {
        $eleve = User::findOrFail($id);
        return view('admin.eleves.edit', compact('eleve'));
    }

    public function update(Request $request, $id)
    {
        $eleve = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'classe' => 'nullable|string',
        ]);

        $eleve->update($request->only('name', 'email', 'classe'));
        
        if ($request->filled('password')) {
            $eleve->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.eleves')->with('success', 'Élève modifié');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.eleves')->with('success', 'Élève supprimé');
    }
}