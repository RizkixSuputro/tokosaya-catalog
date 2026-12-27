 <!--begin::Sidebar-->
 <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
     <!--begin::Sidebar Brand-->
     <div class="sidebar-brand">
         <!--begin::Brand Link-->
         <a href="{{ route('home') }}" class="brand-link">
             <!--begin::Brand Image-->
             <img src="{{ asset('assets/tailstore/images/porterfootwearlogo.png') }}" alt="AdminLTE Logo"
                 class="brand-image opacity-75 shadow" />
             <!--end::Brand Image-->
             <!--begin::Brand Text-->
             <span class="brand-text fw-light">Porter Footwear</span>
             <!--end::Brand Text-->
         </a>
         <!--end::Brand Link-->
     </div>
     <!--end::Sidebar Brand-->
     <!--begin::Sidebar Search-->
     <div class="sidebar-search" role="search">
         <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
         <input type="search" id="sidebar-search-input" class="form-control form-control-sm" placeholder="Filter menu…"
             autocomplete="off" data-lte-toggle="sidebar-search" data-lte-target="#navigation" />
         <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
             No matching pages.
         </p>
     </div>
     <!--end::Sidebar Search-->
     <!--begin::Sidebar Wrapper-->
     <div class="sidebar-wrapper">
         <nav class="mt-2" aria-label="Main navigation">
             <!--begin::Sidebar Menu-->
             <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                 <li class="nav-item">
                     <a href="{{ route('back_office.dashboard') }}" class="nav-link">
                         <i class="nav-icon bi bi-speedometer"></i>
                         <p>
                             Dashboard
                         </p>
                     </a>
                 </li>
                 <li class="nav-item">
                     <a href="{{ route('back_office.kategori.index') }}" class="nav-link">
                         <i class="nav-icon bi bi-speedometer"></i>
                         <p>
                             Kategori
                         </p>
                     </a>

                 </li>
                 <li class="nav-item">
                     <a href="{{ route('back_office.produk.index') }}" class="nav-link">
                         <i class="nav-icon bi bi-speedometer"></i>
                         <p>
                             Produk
                         </p>
                     </a>

                 </li>

                 <li class="nav-item">
                     <a href="{{ route('back_office.pesanan.index') }}"
                         class="nav-link {{ request()->routeIs('back_office.pesanan.*') ? 'active' : '' }}">
                         <i class="nav-icon bi bi-receipt"></i>
                         <p>Pesanan</p>
                     </a>
                 </li>

                 <li class="nav-item">
                     <a href="{{ route('back_office.whatsapp.index') }}"
                         class="nav-link {{ request()->routeIs('back_office.whatsapp.*') ? 'active' : '' }}">
                         <i class="nav-icon bi bi-whatsapp"></i>
                         <p>Riwayat WhatsApp</p>
                     </a>
                 </li>

                 <li class="nav-item">
                     <a href="{{ route('back_office.email.index') }}"
                         class="nav-link {{ request()->routeIs('back_office.email.*') ? 'active' : '' }}">
                         <i class="nav-icon bi bi-envelope"></i>
                         <p>Riwayat Email</p>
                     </a>
                 </li>

                 <li class="nav-item">
                     <a href="{{ route('back_office.pengaturan_toko.edit') }}"
                        class="nav-link {{ request()->routeIs('back_office.pengaturan_toko.*') ? 'active' : '' }}">
                         <i class="nav-icon bi bi-geo-alt"></i>
                         <p>Pengaturan Toko</p>
                     </a>
                 </li>

             </ul>
             <!--end::Sidebar Menu-->


         </nav>
     </div>
     <!--end::Sidebar Wrapper-->
 </aside>
 <!--end::Sidebar-->
