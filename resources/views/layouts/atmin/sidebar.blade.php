<aside class="left-sidebar" data-sidebarbg="skin5">
  <!-- Sidebar scroll-->
  <div class="scroll-sidebar">
      <!-- Sidebar navigation-->
      <nav class="sidebar-nav">
          <ul id="sidebarnav" class="p-t-30">
             
               <li class="sidebar-item"><a href="{{route('admin.dashboard')}}" class="sidebar-link"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard Admin</span></a></li>
              <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-move-resize-variant"></i><span class="hide-menu">Table admin</span></a>
                <ul aria-expanded="false" class="collapse  first-level">
                    <li class="sidebar-item"><a href="{{route('admin.kategori.index')}}" class="sidebar-link"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Table Kategori</span></a></li>
                    <li class="sidebar-item"><a href="{{route('admin.berita.index')}}" class="sidebar-link"><i class="mdi mdi-multiplication-box"></i><span class="hide-menu">Table Berita</span></a></li>
                    <li class="sidebar-item"><a href="{{route('admin.galeri.index')}}" class="sidebar-link"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Table Galeri</span></a></li>
                    <li class="sidebar-item"><a href="{{route('admin.contacts.index')}}" class="sidebar-link"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Table Contact</span></a></li>
                </ul>
            </li>
             
          </ul>
      </nav>
      <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>