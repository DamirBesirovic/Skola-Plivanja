<?php
namespace App\Http\Controllers;

use App\Models\Cas;

class CasController extends Controller
{
    public function index()
    {
        $casovi = Cas::withCount('prijave')->get();
        return response()->json($casovi);
    }
}