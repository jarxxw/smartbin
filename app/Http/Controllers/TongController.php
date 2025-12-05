<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Container;

class TongController extends Controller
{
    public function index()
    {
        // Ambil data dari DB, paginate agar tidak berat
        $tongs = Container::orderBy('id')->paginate(10);

        // debugging sementara (hapus baris dd setelah ok)
        // dd($tongs);

        return view('datatong_admin', compact('tongs'));
    }
}
