<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\UserCustom;

class ProfileController extends Controller
{
    // Afficher le profil d'un utilisateur
    public function show($user_id)
    {
        $profile = Profile::where('user_id', $user_id)->first();
        if (!$profile) {
            return response()->json(['message' => 'Profil non trouvé'], 404);
        }
        return response()->json($profile);
    }

    // Créer un profil pour un utilisateur
    public function store(Request $request, $user_id)
    {
        $request->validate([
            'bio'            => 'nullable|string',
            'favorite_team'  => 'nullable|string|max:255',
            'favorite_movie' => 'nullable|string|max:255',
        ]);

        $user = UserCustom::findOrFail($user_id);

        // Un utilisateur ne peut avoir qu'un seul profil
        if ($user->profile) {
            return response()->json(['message' => 'Profil déjà existant'], 400);
        }

        $profile = Profile::create([
            'user_id'        => $user_id,
            'bio'            => $request->bio,
            'favorite_team'  => $request->favorite_team,
            'favorite_movie' => $request->favorite_movie,
        ]);

        return response()->json([
            'message' => 'Profil créé avec succès',
            'profile' => $profile
        ], 201);
    }

    // Modifier le profil d'un utilisateur
    public function update(Request $request, $user_id)
    {
        $profile = Profile::where('user_id', $user_id)->firstOrFail();

        $request->validate([
            'bio'            => 'nullable|string',
            'favorite_team'  => 'nullable|string|max:255',
            'favorite_movie' => 'nullable|string|max:255',
        ]);

        $profile->update($request->only(['bio', 'favorite_team', 'favorite_movie']));

        return response()->json([
            'message' => 'Profil modifié avec succès',
            'profile' => $profile
        ]);
    }

    // Supprimer le profil d'un utilisateur
    public function destroy($user_id)
    {
        $profile = Profile::where('user_id', $user_id)->firstOrFail();
        $profile->delete();

        return response()->json(['message' => 'Profil supprimé avec succès']);
    }
}
