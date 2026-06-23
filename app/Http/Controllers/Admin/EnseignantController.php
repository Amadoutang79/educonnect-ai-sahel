<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class EnseignantController extends Controller
{
    public function index()
    {
        $enseignants = User::where('role', 'enseignant')->paginate(10);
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
            'password' => 'required|min:8|confirmed',
            'matiere' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'enseignant',
            'matiere' => $request->matiere,
        ]);

        return redirect()->route('admin.enseignants.index')
                         ->with('success', 'Enseignant ajouté avec succès.');
    }

    public function edit(User $enseignant)
    {
        return view('admin.enseignants.edit', compact('enseignant'));
    }

    public function update(Request $request, User $enseignant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $enseignant->id,
            'password' => 'nullable|min:8|confirmed',
            'matiere' => 'nullable|string',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'matiere' => $request->matiere,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $enseignant->update($data);

        return redirect()->route('admin.enseignants.index')
                         ->with('success', 'Enseignant modifié avec succès.');
    }

    public function destroy(User $enseignant)
    {
        $enseignant->delete();
        return redirect()->route('admin.enseignants.index')
                         ->with('success', 'Enseignant supprimé.');
    }
}