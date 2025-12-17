<aside class="d-flex flex-column flex-shrink-0 text-white font-sans" 
       style="width: 280px; height: calc(100vh - 80px); background-color: #2c4594; position: fixed; left: 0; top: 80px; z-index: 1050; overflow-y: auto; overflow-x: hidden; padding-top: 30px;">
    
    <ul class="nav nav-pills flex-column mb-auto w-100 p-0 gap-2"> 
        
        @php
            // LOGIKA ACTIVE STATE
            $isOverview = request()->routeIs('dashboard');
            $isSubsystem = request()->routeIs('subsystems.*');
            $isLighting = request()->routeIs('subsystems.lighting');
            $isEnergy = request()->routeIs('subsystems.energy');
            $isHVAC = request()->routeIs('subsystems.hvac');
            $isMaster = request()->routeIs('master-data');
            $isReport = request()->routeIs('report-analysis');
            
            // KONFIGURASI WARNA
            $bodyBg = '#eff4fa';    
            $sidebarBg = '#2c4594'; 
            $curveSize = '30px';
        @endphp

        <!-- OVERVIEW MENU -->
        <li class="nav-item w-100 position-relative">
            @if($isOverview)
                <!-- Curve Kanan Atas -->
                <div style="position: absolute; right: 0; top: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-bottom-right-radius: {{ $curveSize }}; box-shadow: 15px 15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif

            <a href="{{ route('dashboard') }}" 
               class="nav-link d-flex align-items-center px-4 py-3 position-relative sidebar-menu {{ $isOverview ? 'active' : '' }}"
               style="{{ $isOverview ? "background-color: $bodyBg; color: $sidebarBg; font-weight: bold;" : "color: white; font-weight: 500;" }}">
                
                <div style="width: 24px; display: flex; justify-content: center;" class="me-3 flex-shrink-0">
                    <i class="bi bi-house-door-fill fs-5"></i>
                </div>
                <span style="font-size: 16px;">Overview</span>
            </a>

            @if($isOverview)
                <!-- Curve Kanan Bawah -->
                <div style="position: absolute; right: 0; bottom: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-top-right-radius: {{ $curveSize }}; box-shadow: 15px -15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif
        </li>

        <!-- SUBSYSTEMS MENU (hanya text, tanpa submenu di dalam) -->
        <li class="nav-item w-100 position-relative" style="margin-bottom: 0;">
            @if($isSubsystem)
                <!-- Curve Kanan Atas -->
                <div style="position: absolute; right: 0; top: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-bottom-right-radius: {{ $curveSize }}; box-shadow: 15px 15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif

            <div class="nav-link d-flex align-items-center px-4 py-3 sidebar-menu position-relative {{ $isSubsystem ? 'active' : '' }}" 
                 style="{{ $isSubsystem ? "background-color: $bodyBg; color: $sidebarBg; font-weight: bold; cursor: pointer;" : "color: white; font-weight: 500; cursor: pointer;" }}">
                <div style="width: 24px; display: flex; justify-content: center;" class="me-3 flex-shrink-0">
                    <i class="bi bi-box-seam-fill fs-5"></i>
                </div>
                <span style="font-size: 16px;">Subsystems</span>
            </div>

            @if($isSubsystem)
                <!-- Curve Kanan Bawah -->
                <div style="position: absolute; right: 0; bottom: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-top-right-radius: {{ $curveSize }}; box-shadow: 15px -15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif
        </li>

        <!-- SUBMENU SUBSYSTEMS (di luar <li> subsystems) -->
        <li class="nav-item w-100" style="margin-top: 0; padding-top: 0;">
            <div class="d-flex flex-column gap-2 mt-1 mb-2">
                <a href="{{ route('subsystems.lighting') }}" class="submenu-link {{ $isLighting ? 'text-white fw-bold submenu-active' : '' }}">Lighting</a>
                <a href="{{ route('subsystems.energy') }}" class="submenu-link {{ $isEnergy ? 'text-white fw-bold submenu-active' : '' }}">Energy</a>
                <a href="{{ route('subsystems.hvac') }}" class="submenu-link {{ $isHVAC ? 'text-white fw-bold submenu-active' : '' }}">HVAC</a>
            </div>
        </li>

        <!-- MASTER DATA MENU -->
        <li class="nav-item w-100 position-relative">
            @if($isMaster)
                <!-- Curve Kanan Atas -->
                <div style="position: absolute; right: 0; top: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-bottom-right-radius: {{ $curveSize }}; box-shadow: 15px 15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif

            <a href="{{ route('master-data') }}" 
               class="nav-link d-flex align-items-center px-4 py-3 position-relative sidebar-menu {{ $isMaster ? 'active' : '' }}"
               style="{{ $isMaster ? "background-color: $bodyBg; color: $sidebarBg; font-weight: bold;" : "color: white; font-weight: 500;" }}">
                <div style="width: 24px; display: flex; justify-content: center;" class="me-3 flex-shrink-0">
                    <i class="bi bi-layers-fill fs-5"></i>
                </div>
                <span style="font-size: 16px;">Master Data</span>
            </a>

            @if($isMaster)
                <!-- Curve Kanan Bawah -->
                <div style="position: absolute; right: 0; bottom: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-top-right-radius: {{ $curveSize }}; box-shadow: 15px -15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif
        </li>

        <!-- REPORT ANALYSIS MENU -->
        <li class="nav-item w-100 position-relative">
            @if($isReport)
                <!-- Curve Kanan Atas -->
                <div style="position: absolute; right: 0; top: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-bottom-right-radius: {{ $curveSize }}; box-shadow: 15px 15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif

            <a href="{{ route('report-analysis') }}" 
               class="nav-link d-flex align-items-center px-4 py-3 position-relative sidebar-menu {{ $isReport ? 'active' : '' }}"
               style="{{ $isReport ? "background-color: $bodyBg; color: $sidebarBg; font-weight: bold;" : "color: white; font-weight: 500;" }}">
                <div style="width: 24px; display: flex; justify-content: center;" class="me-3 flex-shrink-0">
                    <i class="bi bi-file-earmark-bar-graph-fill fs-5"></i>
                </div>
                <span style="font-size: 16px;">Report Analysis</span>
            </a>

            @if($isReport)
                <!-- Curve Kanan Bawah -->
                <div style="position: absolute; right: 0; bottom: -{{ $curveSize }}; width: {{ $curveSize }}; height: {{ $curveSize }}; background: transparent; border-top-right-radius: {{ $curveSize }}; box-shadow: 15px -15px 0 15px {{ $bodyBg }}; z-index: 20; pointer-events: none;"></div>
            @endif
        </li>

    </ul>
</aside>

<style>
    /* Base Sidebar Menu Style */
    .sidebar-menu {
        margin-left: 24px; 
        width: calc(100% - 24px) !important;
        border-top-left-radius: 50px !important;
        border-bottom-left-radius: 50px !important;
        transition: all 0.3s ease;
        position: relative;
        z-index: 10;
    }

    /* Hover Effect untuk menu yang TIDAK active */
    .sidebar-menu:not(.active):hover {
        background-color: rgba(255, 255, 255, 0.1);
        padding-left: 2rem !important;
    }

    /* Active State */
    .sidebar-menu.active {
        background-color: #eff4fa;
        color: #2c4594;
        font-weight: bold;
    }

    /* Hilangkan gap antara Subsystems dan submenu */
    .nav-pills .gap-2 {
        gap: 0.5rem;
    }

    /* Submenu Styling */
    .submenu-link {
        text-decoration: none;
        color: rgba(255,255,255,0.7);
        padding: 5px 0;
        padding-left: 5rem;
        display: block;
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .submenu-link:hover {
        color: #ffffff;
        font-weight: 600;
        padding-left: 5.2rem;
    }

    /* Submenu Active State */
    .submenu-link.submenu-active {
        color: #ffffff;
        font-weight: bold;
        text-decoration: underline;
    }

    /* Hide Scrollbar */
    aside::-webkit-scrollbar { 
        width: 0px; 
    }
</style>