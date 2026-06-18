<?php
namespace App\Http\Controllers;

use App\Models\Cas;
use App\Models\Prijava;
use Illuminate\Http\Request;

class PrijavaController extends Controller
{
    public function prijavi(Request $request, $casId)
    {
        $cas = Cas::findOrFail($casId);

        $vecPrijavljen = Prijava::where('user_id', $request->user()->id)
            ->where('cas_id', $casId)->exists();

        if ($vecPrijavljen) {
            return response()->json(['poruka' => 'Već ste prijavljeni na ovaj čas!'], 400);
        }

        if ($cas->prijave()->count() >= $cas->max_mjesta) {
            return response()->json(['poruka' => 'Nema slobodnih mjesta!'], 400);
        }

        Prijava::create(['user_id' => $request->user()->id, 'cas_id' => $casId]);

        return response()->json(['poruka' => 'Uspješno ste se prijavili!'], 201);
    }

    public function mojePrijave(Request $request)
    {
        $prijave = Prijava::with('cas')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json($prijave);
    }

    public function odjavi(Request $request, $casId)
    {
        $prijava = Prijava::where('user_id', $request->user()->id)
            ->where('cas_id', $casId)->first();

        if (!$prijava) {
            return response()->json(['poruka' => 'Niste prijavljeni na ovaj čas!'], 404);
        }

        $prijava->delete();
        return response()->json(['poruka' => 'Uspješno ste se odjavili!']);
    }
}