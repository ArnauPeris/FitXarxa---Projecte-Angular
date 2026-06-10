<?php

namespace App\Http\Controllers;

use App\Models\Entrenador;
use App\Models\Sessio;
use App\Models\Centre;

class ApiController extends Controller
{
    /* --- ENTRENADORS --- */
    public function getEntrenadors()
    {
        $entrenadors = Entrenador::all();

        foreach ($entrenadors as $e) {
            if ($e->imatge) {
                $e->imatge =
                    url('/api/imatges/' . $e->imatge);
            }
        }

        return response()->json($entrenadors);
    }

    public function getEntrenadorById($id)
    {
        $e = Entrenador::find($id);

        if ($e && $e->imatge) {
            $e->imatge =
                url('/api/imatges/' . $e->imatge);
        }

        return response()->json($e);
    }

    public function createEntrenador()
    {
        $nomFitxer = null;

        if (request()->hasFile('imatge')) {
            $fitxer = request()->file('imatge');

            $nomFitxer =
                uniqid()
                . '.'
                . $fitxer->getClientOriginalExtension();

            $fitxer->move(
                env('RUTA_IMATGES'),
                $nomFitxer
            );
        }

        $entrenador = Entrenador::create([
            'nom' => request('nom'),
            'cognoms' => request('cognoms'),
            'imatge' => $nomFitxer
        ]);

        return response()->json($entrenador);
    }

    public function deleteEntrenador($id)
    {
        $entrenador = Entrenador::find($id);

        if (!$entrenador) {
            return response()->json(['error' => 'No trobat'], 404);
        }

        $entrenador->delete();

        return response()->json(['message' => 'Entrenador eliminat']);
    }

    public function getImatge($nomFitxer)
    {
        $ruta =
            env('RUTA_IMATGES')
            . '/'
            . $nomFitxer;

        if (!file_exists($ruta)) {
            abort(404);
        }

        return response()->file($ruta);
    }

    public function editEntrenador($id)
    {
        $entrenador = Entrenador::find($id);

        if (!$entrenador) {
            return response()->json([
                'error' => 'Entrenador no trobat'
            ], 404);
        }

        $nomFitxer = $entrenador->imatge;

        if (request()->hasFile('imatge')) {
            $fitxer = request()->file('imatge');

            $nomFitxer =
                uniqid()
                . '.'
                . $fitxer->getClientOriginalExtension();

            $fitxer->move(
                env('RUTA_IMATGES'),
                $nomFitxer
            );
        }

        $entrenador->update([
            'nom' => request('nom'),
            'cognoms' => request('cognoms'),
            'imatge' => $nomFitxer
        ]);

        return response()->json($entrenador);
    }

    /* --- SESSIONS --- */
    public function getSessios()
    {
        return response()->json(
            Sessio::with('entrenador')->get()
        );
    }

    public function getSessioById($id)
    {
        return response()->json(
            Sessio::with('entrenador')->find($id)
        );
    }

    public function createSessio()
    {
        $sessio = Sessio::create([
            'titol' => request('titol'),
            'dataP' => request('dataP'),
            'places' => request('places'),
            'entrenador_id' => request('entrenador_id')
        ]);

        return response()->json($sessio);
    }

    public function updateSessio($id)
    {
        $sessio = Sessio::find($id);

        if (!$sessio) {
            return response()->json(['error' => 'No trobada'], 404);
        }

        $sessio->update([
            'titol' => request('titol'),
            'dataP' => request('dataP'),
            'places' => request('places'),
            'entrenador_id' => request('entrenador_id')
        ]);

        return response()->json($sessio);
    }

    public function deleteSessio($id)
    {
        $sessio = Sessio::find($id);

        if (!$sessio) {
            return response()->json(['error' => 'No trobada'], 404);
        }

        $sessio->delete();

        return response()->json(['message' => 'Sessió eliminada']);
    }
    /* --- CENTRES --- */

    public function getCentres()
    {
        return response()->json(
            Centre::all()
        );
    }

    public function getCentreById($id)
    {
        return response()->json(
            Centre::find($id)
        );
    }

    public function createCentre()
    {
        $centre = Centre::create([
            'nom' => request('nom'),
            'adreca' => request('adreca')
        ]);

        return response()->json($centre);
    }

    /* --- CENTRE-SESSIO --- */

    public function addCentreSessio($idCentre, $idSessio)
    {
        $centre = Centre::find($idCentre);

        $centre->sessios()->attach($idSessio);

        return response()->json([
            'message' => 'Associació creada'
        ]);
    }

    public function removeCentreSessio($idCentre, $idSessio)
    {
        $centre = Centre::find($idCentre);

        $centre->sessios()->detach($idSessio);

        return response()->json([
            'message' => 'Associació eliminada'
        ]);
    }

    public function centresPerSessio($idSessio)
    {
        $sessio = Sessio::with('centres')->find($idSessio);

        return response()->json(
            $sessio->centres
        );
    }
}
