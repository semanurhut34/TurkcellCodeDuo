<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kullanici;

class KullaniciController extends Controller
{
    // Sayfayı göster
public function listele(Request $request)
{
    // Formdan gelen id
    $kullaniciId = $request->input('kullanici_id');

    // İlgili kullanıcıyı çek
    $kullanici = Kullanici::where('id', $kullaniciId)->first();

    $toplamGb   = $kullanici->harcanan_gb + $kullanici->kalan_gb;
    $kalanYuzdeGb = ($kullanici->kalan_gb / $toplamGb) * 100;

    $toplamdk   = $kullanici->harcanan_dk + $kullanici->kalan_dk;
    $kalanYuzdeDk = ($kullanici->kalan_dk / $toplamdk) * 100;

    $toplamsms   = $kullanici->harcanan_sms + $kullanici->kalan_sms;
    $kalanYuzdeSms = ($kullanici->kalan_sms / $toplamsms) * 100;

    $toplamGb = $kullanici->harcanan_gb + $kullanici->kalan_gb;
    $gunSayisi = 30; // paket süresi 30 gün diyelim
    $gunlukHak = round (($toplamGb / $gunSayisi), 2 )  ; // günlük hakkı
   
    $haftalikHakGb = round(($toplamGb / $gunSayisi) * 7, 2);
     
    $toplamDk = $kullanici->harcanan_dk + $kullanici->kalan_dk;
    $gunSayisi = 30; // paket süresi 30 gün diyelim
    $gunlukHakDk = round (($toplamDk / $gunSayisi), 2 )  ; // günlük hakkı
    $haftalikHakDk = round(($toplamDk / $gunSayisi) * 7, 2);

    $toplamSms = $kullanici->harcanan_sms + $kullanici->kalan_sms;
    $gunSayisi = 30; // paket süresi 30 gün diyelim
    $gunlukHakSms = round (($toplamSms / $gunSayisi), 2 )  ; // günlük hakkı
    
    $haftalikHakSms =  round (( $gunlukHakSms * 7), 2 )   ;
    
    $gbHesaplama= ($kullanici->harcanan_gb + $kullanici->kalan_gb) * 0.10;
    $mesaj=null;
   if($kullanici->kalan_gb < $gbHesaplama) {
       // Kalan GB, hesaplanan GB'den azsa
       $mesaj= "İnternetinizin %10\'undan az kalmıştır.";
   }
   elseif($kullanici->kalan_gun <= 3){
      $mesaj= "Kalan gün sayınız 3 günden azdır.";
   }

    // Eğer kullanıcı bulunmazsa hata döndür
    if (!$kullanici) {
        abort(404, 'Kullanıcı bulunamadı.');
    }

    // View'e gönder
    return view('profile', compact('kullanici', 'kalanYuzdeGb', 'gunlukHak', 'kalanYuzdeDk', 'kalanYuzdeSms','gunlukHakDk', 'gunlukHakSms','haftalikHakGb','haftalikHakDk','haftalikHakSms','toplamDk','toplamGb', 'mesaj'));
}

   
}
