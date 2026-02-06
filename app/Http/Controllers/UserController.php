<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware('permission:gereUtilisateurs')->only('listeUsers', 'edit', 'update', 'destroy');
    }
    public function listUsers(Request $request)
    {
        #$users = User::with('roles')->paginate(10);
        $roles = Role::all();
        $query = User::with('roles');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $users = $query->paginate(10);

        return view('users.liste', compact('users', 'roles'));
    }
    
    
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        // Remplacer les rôles existants
        $user->syncRoles([$request->role]);

        return redirect()->route('listeUsers')
            ->with('success', 'Rôle mis à jour avec succès');
    }

    public function destroy(User $user)
    {
        // Empêcher la suppression de l’admin principal
        if ($user->hasRole('admin')) {
            return back()->with('error', 'Impossible de supprimer un administrateur');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé');
    }
}
