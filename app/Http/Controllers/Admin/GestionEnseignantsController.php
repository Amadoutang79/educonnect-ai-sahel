<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GestionEnseignantsController extends Controller
{
    public function index()
    {
        $enseignants = User::where('role', 'enseignant')->get();
        return view('admin.enseignants.index', compact('enseignants'));
    }

    public function create()
    {
        return view('admin.enseignants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'matiere' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'enseignant',
            'matiere' => $request->matiere,
        ]);

        return redirect()->route('admin.enseignants')->with('success', 'Enseignant ajouté');
    }

    public function edit($id)
    {
        $enseignant = User::findOrFail($id);
        return view('admin.enseignants.edit', compact('enseignant'));
    }

    public function update(Request $request, $id)
    {
        $enseignant = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'matiere' => 'nullable|string',
        ]);

        $enseignant->update($request->only('name', 'email', 'matiere'));
        if ($request->filled('password')) {
            $enseignant->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.enseignants')->with('success', 'Enseignant modifié');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.enseignants')->with('success', 'Enseignant supprimé');
    }
}