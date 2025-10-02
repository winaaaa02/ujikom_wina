<?php

namespace App\Http\Controllers;

use App\Models\eskul;
use Illuminate\Http\Request;

class EskulController extends Controller
{
    public function eskul() {
        $data = eskul::all();
        return view("ekstrakulikuler",compact("data"));
    }
}
