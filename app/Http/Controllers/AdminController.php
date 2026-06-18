<?php
namespace App\Http\Controllers;

use App\Models\Cas;
use App\Models\Prijava;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function sviKorisnici()
    {
        return response()->json(User::all());
    }

    public function kreirajCas(Request $request)
    {
        $request->validate([
            'naziv'         => 'required|string',
            'instruktor'    => 'required|string',
            'datum_vrijeme' => 'required|date',
            'max_mjesta'    => 'required|integer|min:1',
            'cijena'        => 'required|numeric|min:0',
        ]);

        $cas = Cas::create($request->all());
        return response()->json(['poruka' => 'Čas kreiran!', 'cas' => $cas], 201);
    }

    public function azurirajCas(Request $request, $id)
    {
        $cas = Cas::findOrFail($id);
        $cas->update($request->all());
        return response()->json(['poruka' => 'Čas ažuriran!', 'cas' => $cas]);
    }

    public function obrisiCas($id)
    {
        Cas::findOrFail($id)->delete();
        return response()->json(['poruka' => 'Čas obrisan!']);
    }

    public function svePrijave()
    {
        $prijave = Prijava::with(['korisnik', 'cas'])->get();
        return response()->json($prijave);
    }
}