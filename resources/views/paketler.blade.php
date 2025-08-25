@extends('layouts/master')
@section('content')
<div class="page-content-wrapper">
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Mevcut Paketler</h4>
                    </div>
                    <div class="card-body">
                        @if(isset($paket))
                    
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Paket ID</th>
                                            <th>Paket Adı</th>
                                            <th>Dakika</th>
                                            <th>İnternet</th>
                                            <th>SMS</th>
                                            <th>Fiyat</th>
                                            <th>Süre</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                            <tr>
                                                <td>{{ $paket->id }}</td>
                                                <td>{{ $paket->paket_adi }}</td>
                                                <td>{{ $paket->dakika }} DK</td>
                                                <td>{{ $paket->internet }} GB</td>
                                                <td>{{ $paket->sms }} SMS</td>
                                                <td>{{ number_format($paket->fiyat, 2) }} TL</td>
                                                <td>{{ $paket->sure }} Gün</td>
                                            </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                              
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
 <div class="container-fluid">
            <!-- Tarife Kataloğu Başlığı -->
            <div class="row mb-4">
               <div class="col-12">
                 <div class="card radius-10" style="background: linear-gradient(45deg, #0066cc, #00aaff); border: none;">
                   <div class="card-body text-center">
                     <div class="d-flex align-items-center justify-content-center gap-3">
                       <div style="font-size: 2rem;">🏷️</div>
                       <div class="text-white">
                         <h5 class="mb-0 text-white">Tarife Kataloğu</h5>
                         <p class="mb-0 text-white-50">Size en uygun tarife planını seçin</p>
                       </div>
                       <div style="font-size: 2rem;">📋</div>
                     </div>
                   </div>
                 </div>
               </div>
             </div>

             <!-- Tarife Planları -->
             <div class="row">
               <div class="col-12">
                 <h5 class="mb-3" style="color: #0066cc; font-weight: 600;">
                   💼 Mevcut Tarife Planları
                 </h5>
               </div>
             </div>

             <div class="row">
               @foreach($paketler as $paket)
              
               <div class="col-md-4 mb-4">
                 <div class="card radius-10 h-100">
                   <div class="card-header text-center" style="background: linear-gradient(45deg, #28a745, #20c997); color: white;">
                     <h5 class="mb-0">📱 {{ $paket->paket_adi }}</h5>
                     <h3 class="mt-2 mb-0">₺{{ number_format($paket->fiyat, 2) }}</h3>
                     <small>{{ $paket->sure }} Gün</small>
                   </div>
                   <div class="card-body">
                     <ul class="list-unstyled">
                       <li class="mb-2">✅ {{ $paket->internet }} GB İnternet</li>
                       <li class="mb-2">✅ {{ $paket->dakika }} Dakika Konuşma</li>
                       <li class="mb-2">✅ {{ $paket->sms }} SMS</li>
                       <li class="mb-2">✅ Sosyal Medya Paketi</li>
                       <li class="mb-2">❌ Uluslararası Arama</li>
                       <li class="mb-2">❌ Premium Destek</li>
                     </ul>
                     <div class="text-center mt-3"> <div id="mesaj">
                       <button class="btn btn-success btn-sm paket-btn" 
        data-paket-id="{{ $paket->id }}" 
        data-kullanici-id="{{ $kullanici->id }}">
    Bu Planı Seç
</button></div>
                     </div>
                   </div>
                 </div>
               </div>
               @endforeach
                 </div>
               </div>

              
             <!-- Ek Paketler 
             <div class="row mt-4">
               <div class="col-12">
                 <h5 class="mb-3" style="color: #0066cc; font-weight: 600;">
                   🎁 Ek Paketler
                 </h5>
               </div>
             </div>

             <div class="row">
                Internet Paketi 
               <div class="col-md-3 mb-3">
                 <div class="card radius-10">
                   <div class="card-body text-center">
                     <div style="font-size: 2rem; margin-bottom: 10px;">📶</div>
                     <h6 class="mb-2">Ekstra İnternet</h6>
                     <p class="mb-1 text-primary h5">+5 GB</p>
                     <p class="mb-2 text-muted">₺15/ay</p>
                     <button class="btn btn-outline-primary btn-sm">Ekle</button>
                   </div>
                 </div>
               </div>

                Dakika Paketi 
               <div class="col-md-3 mb-3">
                 <div class="card radius-10">
                   <div class="card-body text-center">
                     <div style="font-size: 2rem; margin-bottom: 10px;">📞</div>
                     <h6 class="mb-2">Ekstra Dakika</h6>
                     <p class="mb-1 text-success h5">+300 dk</p>
                     <p class="mb-2 text-muted">₺20/ay</p>
                     <button class="btn btn-outline-success btn-sm">Ekle</button>
                   </div>
                 </div>
               </div>

               SMS Paketi 
               <div class="col-md-3 mb-3">
                 <div class="card radius-10">
                   <div class="card-body text-center">
                     <div style="font-size: 2rem; margin-bottom: 10px;">💬</div>
                     <h6 class="mb-2">Ekstra SMS</h6>
                     <p class="mb-1 text-warning h5">+100 SMS</p>
                     <p class="mb-2 text-muted">₺10/ay</p>
                     <button class="btn btn-outline-warning btn-sm">Ekle</button>
                   </div>
                 </div>
               </div> -->

               
             </div>

           </div></div>
@endsection



   