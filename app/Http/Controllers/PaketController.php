<?php

namespace App\Http\Controllers;

use App\Models\Kullanici;
use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    // Kullanıcının mevcut paketini getiren method
  
         public function paket($kullanici_id)
    {
         
        // Tüm paketleri al
        $paketler = Paket::all();

        if ($paketler->isEmpty()) {
            abort(404, 'Paket bulunamadı.');
        }

        $paket = null;

        // Eğer request ile kullanıcı id geldiyse mevcut paketini al
     $kullanici = Kullanici::where('id', $kullanici_id)->first();
     $paket= Paket::where('paket_adi', $kullanici->mevcut_paket)->first();


     

        return view('paketler', compact('paketler', 'paket', 'kullanici'));
    }
    public function degistir(Request $request)
{
    $paket = Paket::find($request->paket_id);
    $kullanici = Kullanici::find($request->kullanici_id);

    if (!$paket || !$kullanici) {
        return response()->json([
            'status' => 'error', 
            'message' => 'Kullanıcı veya paket bulunamadı.'
        ]);
    }

    // Kullanıcının paketini güncelle
    $kullanici->paket_id = $paket->id;
    $kullanici->save();

    return response()->json([
        'status' => 'success',
        'message' => "Paket değişikliği başarılı: {$paket->paket_adi}"
    ]);
}

}
