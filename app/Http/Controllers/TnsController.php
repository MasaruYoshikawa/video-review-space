<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TnsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       if(Auth::user()->tnsConsented){
           return redirect()->intended(route('dashboard'));
       }else{
           return view('livewire.tns', ['showConsent' => true]);
       }
    }

    public function show(Request $request)
    {
        return view('livewire.tns', ['showConsent' => false]);
    }

    public function consent(Request $request)
    {
    /** @var User $user */
       $user = Auth::user();
       $user->tnsConsented = true;
       $user->save();

       return redirect()->intended(route('dashboard'));
    }

}
