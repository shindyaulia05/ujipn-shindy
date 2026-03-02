<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aspirasi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
  public function index()
  {
    $data = [
        'title'=>'Dashboard admin',
        'aspirasi' => Aspirasi::orderBy('created_at', 'DESC')->get(),
        'total_aspirasi' => Aspirasi::all()->count(),
        'aspirasi_menunggu' => Aspirasi::where('status', 'menunggu')->get()->count(),
        'aspirasi_diproses' => Aspirasi::where('status', 'diproses')->get()->count(),
        'aspirasi_selesai' => Aspirasi::where('status', 'selesai')->get()->count(),
    ];
    return view('admin.dashboard', $data);
  }

  
}
