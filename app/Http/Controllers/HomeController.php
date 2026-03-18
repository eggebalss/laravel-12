<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        // $name = ;
        // $email = ;
        $data = [
            'title' => 'Prodi SI Unja',
            'nama' => 'iqbal',
            'email' => 'iqbalkhairullah@gmail.com'
        ];
        return view('home', compact('data'));
    }
}
