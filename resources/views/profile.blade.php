@extends('layouts/master')
@section('content')
  <!-- start page content wrapper-->
        <div class="page-content-wrapper">
          <!-- start page content-->
         <div class="page-content">

          <div class="container-fluid">
            <!-- Hat Türü Bilgisi -->
            <div class="row mb-4">
               <div class="col-12">
                 <div class="card radius-10" style="background: linear-gradient(45deg, #0066cc, #00aaff); border: none;">
                   <div class="card-body text-center">
                     <div class="d-flex align-items-center justify-content-center gap-3">
                       <div style="font-size: 2rem;">📋</div>
                       <div class="text-white">
                         <h5 class="mb-0 text-white">Hat Türü: {{ $kullanici ->hat_turu }}</h5>
                         <p class="mb-0 text-white-50">Premium Müşteri</p>
                       </div>
                       <div style="font-size: 2rem;">✅</div>
                     </div>
                   </div>
                 </div>
               </div>
             </div>

             <div class="row">
               <div class="col-12">
                 <h5 class="mb-3" style="color: #0066cc; font-weight: 600;">
                   📊 Kalan Kullanımlarım
                 </h5>
               </div>
             </div>

             <div class="row row-cols-1 row-cols-lg-3">
              <div class="col">
                <div class="card radius-10">
                   <div class="card-body">
                     <div class="d-flex align-items-center gap-2">
                       <div class="fs-5" style="color: #0066cc;">📶</div>
                       <div><p class="mb-0" style="color: #0066cc; font-weight: 600;">İnternet</p></div>
                     </div>
                     <div class="d-flex align-items-center mt-3">
                      <div>
                        <h4 class="mb-0" style="color: #0066cc;">{{ $kullanici ->harcanan_gb }} GB</h4>
                        <p class="mb-0 font-13">Bu Ay Kullanılan</p>
                      </div>
                      <div class="ms-auto">
                        <div class="w_chart" id="chart8" data-percent="{{ $kalanYuzdeGb }}">
                          <span class="w_percent"></span>
                        </div>
                      </div>
                     </div>
                   </div>
                  </div>
               </div>
               <div class="col">
                <div class="card radius-10">
                   <div class="card-body">
                     <div class="d-flex align-items-center gap-2">
                       <div class="fs-5" style="color: #28a745;">📞</div>
                       <div><p class="mb-0" style="color: #28a745; font-weight: 600;">Dakika</p></div>
                     </div>
                     <div class="d-flex align-items-center mt-3">
                      <div>
                        <h4 class="mb-0" style="color: #28a745;">{{ $kullanici ->harcanan_dk }} dk</h4>
                        <p class="mb-0 font-13">Bu Ay Kullanılan</p>
                      </div>
                      <div class="ms-auto">
                        <div class="w_chart" id="chart9" data-percent="{{ $kalanYuzdeDk}}">
                          <span class="w_percent"></span>
                        </div>
                      </div>
                     </div>
                   </div>
                  </div>
               </div>
               <div class="col">
                <div class="card radius-10">
                   <div class="card-body">
                     <div class="d-flex align-items-center gap-2">
                       <div class="fs-5" style="color: #ffc107;">💬</div>
                       <div><p class="mb-0" style="color: #ffc107; font-weight: 600;">SMS</p></div>
                     </div>
                     <div class="d-flex align-items-center mt-3">
                      <div>
                        <h4 class="mb-0" style="color: #ffc107;">{{ $kullanici ->harcanan_sms }} SMS</h4>
                        <p class="mb-0 font-13">Bu Ay Kullanılan</p>
                      </div>
                      <div class="ms-auto">
                        <div class="w_chart" id="chart10" data-percent="{{$kalanYuzdeSms}}">
                          <span class="w_percent"></span>
                        </div>
                      </div>
                     </div>
                   </div>
                  </div>
               </div>
             </div><!--end row-->
              <!-- Kullanım Detay Grafikleri -->
             <div class="row mt-4">
               <div class="col-12">
                 <h5 class="mb-3" style="color: #0066cc; font-weight: 600;">
                   📈 Kullanım Detayları
                 </h5>
               </div>
             </div>

             <div class="row row-cols-1 row-cols-lg-3">
               <!-- Günlük Kullanım -->
               <div class="col mb-3">
                 <div class="card radius-10" style="height: 160px;">
                   <div class="card-body text-center p-3">
                     <h6 class="mb-2" style="color: #0066cc; font-weight: 600; font-size: 0.85rem;">📅 Günlük</h6>
                     
                     <!-- 3 Grafik Yan Yana -->
                     <div class="d-flex justify-content-around align-items-center" style="height: 100px;">
                       <!-- İnternet -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#0066cc 0% 65%, #e6e6e6 65% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.7rem; font-weight: bold; color: #0066cc;">{{$gunlukHak}}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">İnternet</div>
                       </div>
                       
                       <!-- Dakika -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#28a745 0% 45%, #e6e6e6 45% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.7rem; font-weight: bold; color: #28a745;">{{ $gunlukHakDk }}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">Dakika</div>
                       </div>
                       
                       <!-- SMS -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#28a745 0% 30%, #e6e6e6 30% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.7rem; font-weight: bold; color: #28a745;">{{$gunlukHakSms}}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">SMS</div>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>

               <!-- Haftalık Kullanım -->
               <div class="col mb-3">
                 <div class="card radius-10" style="height: 160px;">
                   <div class="card-body text-center p-3">
                     <h6 class="mb-2" style="color: #0066cc; font-weight: 600; font-size: 0.85rem;">📊 Haftalık</h6>
                     
                     <!-- 3 Grafik Yan Yana -->
                     <div class="d-flex justify-content-around align-items-center" style="height: 100px;">
                       <!-- İnternet -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#ffc107 0% 85%, #e6e6e6 85% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.7rem; font-weight: bold; color: #ffc107;">{{ $haftalikHakGb }}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">İnternet</div>
                       </div>
                       
                       <!-- Dakika -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#ffc107 0% 70%, #e6e6e6 70% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.7rem; font-weight: bold; color: #ffc107;">{{ $haftalikHakDk }}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">Dakika</div>
                       </div>
                       
                       <!-- SMS -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#28a745 0% 60%, #e6e6e6 60% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.7rem; font-weight: bold; color: #28a745;">{{$haftalikHakSms}}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">SMS</div>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>

               <!-- Geçen Ay Kullanım -->
               <div class="col mb-3">
                 <div class="card radius-10" style="height: 160px;">
                   <div class="card-body text-center p-3">
                     <h6 class="mb-2" style="color: #0066cc; font-weight: 600; font-size: 0.85rem;">📆 Geçen Ay</h6>
                     
                     <!-- 3 Grafik Yan Yana -->
                     <div class="d-flex justify-content-around align-items-center" style="height: 100px;">
                       <!-- İnternet -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#dc3545 0% 90%, #e6e6e6 90% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.6rem; font-weight: bold; color: #dc3545;">{{ $kullanici->harcanan_gb }}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">İnternet</div>
                       </div>
                       
                       <!-- Dakika -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#dc3545 0% 95%, #e6e6e6 95% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.6rem; font-weight: bold; color: #dc3545;">{{ $kullanici->harcanan_dk }}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">Dakika</div>
                       </div>
                       
                       <!-- SMS -->
                       <div class="text-center">
                         <div class="progress-chart mx-auto" style="width: 60px; height: 60px; position: relative;">
                           <div style="width: 60px; height: 60px; border-radius: 50%; background: conic-gradient(#ffc107 0% 80%, #e6e6e6 80% 100%); display: flex; align-items: center; justify-content: center;">
                             <div style="background: white; border-radius: 50%; width: 45px; height: 45px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                               <div style="font-size: 0.7rem; font-weight: bold; color: #ffc107;">{{$kullanici->harcanan_sms}}</div>
                             </div>
                           </div>
                         </div>
                         <div style="font-size: 0.6rem; color: #666; margin-top: 2px;">SMS</div>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>
             </div><!--end usage charts row-->

             <!-- Ay Sonu Tahmin Bölümü -->
             <div class="row mt-4">
               <div class="col-12">
                 <h5 class="mb-3" style="color: #0066cc; font-weight: 600;">
                   🔮 Ay Sonu Tahminleri
                 </h5>
               </div>
             </div>

             <div class="row">
               <!-- Kalan Gün Bilgisi -->
               <div class="col-md-4 mb-3">
                 <div class="card radius-10" style="background: linear-gradient(45deg, #17a2b8, #20c997); border: none;">
                   <div class="card-body text-center text-white">
                     <div style="font-size: 2rem; margin-bottom: 10px;">📅</div>
                     <h4 class="mb-1">{{ $kullanici->kalan_gun }} Gün</h4>
                     <p class="mb-0" style="font-size: 0.9rem;">Ay Sonuna Kalan</p>
                     <small style="opacity: 0.8;"></small>
                   </div>
                 </div>
               </div>

               <!-- Beklenen İnternet Tüketimi -->
               <div class="col-md-4 mb-3">
                 <div class="card radius-10" style="background: linear-gradient(45deg, #0066cc, #00aaff); border: none;">
                   <div class="card-body text-center text-white">
                     <div style="font-size: 2rem; margin-bottom: 10px;">📶</div>
                     <h4 class="mb-1">{{ $toplamGb }} GB</h4>
                     <p class="mb-0" style="font-size: 0.9rem;">Beklenen Toplam İnternet</p>
                     <small style="opacity: 0.8;"></small>
                   </div>
                 </div>
               </div>

               <!-- Beklenen Dakika Tüketimi -->
               <div class="col-md-4 mb-3">
                 <div class="card radius-10" style="background: linear-gradient(45deg, #28a745, #20c997); border: none;">
                   <div class="card-body text-center text-white">
                     <div style="font-size: 2rem; margin-bottom: 10px;">📞</div>
                     <h4 class="mb-1">{{$toplamDk}} dk</h4>
                     <p class="mb-0" style="font-size: 0.9rem;">Beklenen Toplam Dakika</p>
                     <small style="opacity: 0.8;"></small>
                   </div>
                 </div>
               </div>
             </div>

             <!-- Uyarı/Öneri Kartları -->
             <div class="row mt-2">
               <div class="col-md-6 mb-3">
                 <div class="card radius-10" style="border-left: 4px solid #ffc107;">
                   <div class="card-body">
                     <div class="d-flex align-items-center gap-2">
                       <div style="font-size: 1.5rem;">⚠️</div>
                       <div>
                         <h6 class="mb-1" style="color: #ffc107;">İnternet Kullanım Uyarısı</h6>
                         <p class="mb-0" style="font-size: 0.85rem;">Mevcut hızla ay sonunda 4.5GB aşım bekleniyor.</p>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>

               <div class="col-md-6 mb-3">
                 <div class="card radius-10" style="border-left: 4px solid #28a745;">
                   <div class="card-body">
                     <div class="d-flex align-items-center gap-2">
                       <div style="font-size: 1.5rem;">💡</div>
                       <div>
                         <h6 class="mb-1" style="color: #28a745;">Tasarruf Önerisi</h6>
                         <p class="mb-0" style="font-size: 0.85rem;">Premium pakete geçerek aylık 45₺ tasarruf edebilirsiniz.</p>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>
             </div>

             <!-- Uyarı Mesajı Barı -->
             <div class="row mt-4">
               <div class="col-12">
                 <div class="card radius-10" style="background: linear-gradient(45deg, #0066cc, #00aaff); border: none;">
                   <div class="card-body text-center">
                     <div class="d-flex align-items-center justify-content-center gap-3">
                       <div style="font-size: 2rem;">⚠️</div>
                       <div class="text-white">
                         <h5 class="mb-0 text-white">Sistem Uyarısı</h5>
                         <p class="mb-0 text-white-50">{{$mesaj}}</p>
                       </div>
                       <div style="font-size: 2rem;">📢</div>
                     </div>
                   </div>
                 </div>
               </div>
             </div>

          </div>
          <!-- end page content-->
         </div>
         
@endsection

      


