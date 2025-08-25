
  <body>
 <!--start wrapper-->
    <div class="wrapper">
       <!--start sidebar -->
       <aside class="sidebar-wrapper" data-simplebar="true">
        <div class="sidebar-header">
          <div>
            <h4 class="logo-text" style="color: #0066cc;">
              📱 <span style="background: linear-gradient(45deg, #0066cc, #00aaff, #0099ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Turkcell</span> <span style="color: #ff6600;">Pro</span>
            </h4>
          </div>
          <div class="toggle-icon ms-auto"><ion-icon name="menu-sharp"></ion-icon>
          </div>
        </div>
        <!--navigation-->
        <ul class="metismenu" id="menu">
          <li>
            <a href="{{ route('profile') }}">
              <div class="parent-icon"><ion-icon name="person-sharp"></ion-icon>
              </div>
              <div class="menu-title">Anasayfa</div>
            </a>
          </li>
          <li>

            <a href="{{ route('paketler', $kullanici->id) }}">
              <div class="parent-icon"><ion-icon name="speedometer-sharp"></ion-icon>
              </div>
              <div class="menu-title">Tarife Kataloğu</div>
            </a>
          </li>
        

        </ul>
        <!--end navigation-->
        
        </ul>
        <!--end navigation-->
     </aside>
     <!--end sidebar -->

        <!--start top header-->
          <header class="top-header">
            <nav class="navbar navbar-expand gap-3">
             <div class="top-navbar-right ms-auto">
              <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                  <a class="nav-link dark-mode-icon" href="javascript:;">
                    <div class="mode-icon">
                      <ion-icon name="moon-sharp"></ion-icon> 
                    </div>
                  </a>
                </li>
              </ul>
             </div>
          </header>
        <!--end top header-->
