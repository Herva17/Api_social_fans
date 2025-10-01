<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserCustom;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function index()
    {
        return UserCustom::all();
    }

    public function show($id)
    {
        return UserCustom::findOrFail($id);
    }


    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            ]);

            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
            }

            $user = UserCustom::create([
                'name'       => $request->name,
                'email'      => $request->email,
                'password'   => bcrypt($request->password),
                'avatar'     => $avatarPath ? url('storage/' . $avatarPath) : null,
                'created_at' => now(),
            ]);

            return response()->json([
                'message' => 'Utilisateur créé avec succès',
                'user'    => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création de l’utilisateur',
                'error'   => $e->getMessage()
            ], 400);
        }
    }

    public function update(Request $request, $id)
    {
        $user = UserCustom::findOrFail($id);

        $request->validate([
            'name'     => 'sometimes|string|max:255',
            'email'    => 'sometimes|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:6',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->has('name')) {
            $user->name = $request->input('name');
        }
        if ($request->has('email')) {
            $user->email = $request->input('email');
        }
        if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = url('storage/' . $avatarPath);
        }

        // Ajoute cette ligne pour voir ce que tu reçois

        $user->save();
        $user->refresh();

        return response()->json([
            'message' => 'Utilisateur modifié avec succès',
            'user'    => $user
        ]);
    }

   public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    $user = UserCustom::where('email', $request->email)->first();

    // Utilise Hash::check pour comparer le mot de passe
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Identifiants invalides'], 401);
    }

    return response()->json([
        'message' => 'Connexion réussie',
        'user'    => $user,
    ]);
}
// ...existing code...
    public function destroy($id)
    {
        $user = UserCustom::findOrFail($id);
        $user->delete();

        return [
            'message' => 'Utilisateur supprimé avec succès',
            'id' => $id
        ];
    }
}
