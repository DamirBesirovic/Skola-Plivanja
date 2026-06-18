<?php
namespace App\Http\Controllers;

use App\Models\Cas;
use App\Models\Prijava;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{
    public function loginPage()
    {
        if (Auth::check()) return redirect('/casovi');
        return view('login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect('/casovi');
        }

        return back()->with('greska', 'Pogrešan email ili lozinka!');
    }

    public function registerPage()
    {
        if (Auth::check()) return redirect('/casovi');
        return view('register');
    }

    public function registerPost(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'klijent',
        ]);

        Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        return redirect('/casovi');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }

    public function casovi()
    {
        if (!Auth::check()) return redirect('/login');
        $casovi   = Cas::withCount('prijave')->get();
        $prijave  = Prijava::where('user_id', Auth::id())->pluck('cas_id')->toArray();
        return view('casovi', compact('casovi', 'prijave'));
    }

    public function prijavi($id)
    {
        if (!Auth::check()) return redirect('/login');
        $cas = Cas::findOrFail($id);
        $vecPrijavljen = Prijava::where('user_id', Auth::id())->where('cas_id', $id)->exists();
        if (!$vecPrijavljen && $cas->prijave()->count() < $cas->max_mjesta) {
            Prijava::create(['user_id' => Auth::id(), 'cas_id' => $id]);
        }
        return redirect('/casovi');
    }

    public function odjavi($id)
    {
        if (!Auth::check()) return redirect('/login');
        Prijava::where('user_id', Auth::id())->where('cas_id', $id)->delete();
        return redirect('/casovi');
    }

    public function adminPanel()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/casovi');
        $casovi    = Cas::withCount('prijave')->get();
        $korisnici = User::all();
        $prijave   = Prijava::with(['korisnik', 'cas'])->get();
        return view('admin', compact('casovi', 'korisnici', 'prijave'));
    }

    public function kreirajCas(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/casovi');
        $request->validate([
            'naziv'         => 'required',
            'instruktor'    => 'required',
            'datum_vrijeme' => 'required|date',
            'max_mjesta'    => 'required|integer|min:1',
            'cijena'        => 'required|numeric',
        ]);
        Cas::create($request->all());
        return redirect('/admin')->with('uspjeh', 'Čas uspješno kreiran!');
    }

    public function obrisiCas($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') return redirect('/casovi');
        Cas::findOrFail($id)->delete();
        return redirect('/admin')->with('uspjeh', 'Čas obrisan!');
    }
}