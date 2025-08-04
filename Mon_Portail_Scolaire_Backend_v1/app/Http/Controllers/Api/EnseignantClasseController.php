<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enseignant;
use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EnseignantClasseController extends Controller
{
    /**
     * Affecter un enseignant à des classes (Admin)
     */
    public function affecter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'enseignant_id' => 'required|exists:enseignants,id',
            'classe_ids' => 'required|array',
            'classe_ids.*' => 'exists:classes,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $enseignant = Enseignant::find($request->enseignant_id);
        $enseignant->classes()->sync($request->classe_ids);

        return response()->json([
            'success' => true,
            'message' => 'Enseignant affecté aux classes avec succès',
            'data' => $enseignant->load('classes')
        ]);
    }

    /**
     * Retirer un enseignant d'une classe (Admin)
     */
    public function retirer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'enseignant_id' => 'required|exists:enseignants,id',
            'classe_id' => 'required|exists:classes,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $enseignant = Enseignant::find($request->enseignant_id);
        $enseignant->classes()->detach($request->classe_id);

        return response()->json([
            'success' => true,
            'message' => 'Enseignant retiré de la classe avec succès'
        ]);
    }
}