<header class="app-header d-flex align-items-center w-100 bg-white shadow-sm" 
        style="height: 80px; position: fixed; top: 0; left: 0; z-index: 1060; padding: 0;">
    
    <!-- Logo Section -->
    <div class="d-flex align-items-center ps-5" style="width: 300px; min-width: 300px;">
        <a href="{{ route('selection.buildings') }}" class="d-flex align-items-center gap-3 text-decoration-none">
            <div class="logo-container">
                <img src="{{ asset('assets/media/svg/logo-javadwipa.svg') }}" 
                    alt="Javadwipa Logo" 
                    style="width: 50px; height: 50px; cursor: pointer; transition: transform 0.2s ease;"
                    onmouseover="this.style.transform='scale(1.05)'"
                    onmouseout="this.style.transform='scale(1)'">
            </div>
        </a>
    </div>

    <!-- Spacer -->
    <div class="flex-grow-1 px-4"></div>

    <!-- Right Section: Icons & User Profile -->
    <div class="d-flex align-items-center gap-4 pe-5">
        
        <!-- Search Icon -->
        <button class="btn btn-link p-0 hover-icon" style="color: #6b7280; border: none; background: none;">
            <i class="bi bi-search fs-4"></i>
        </button>

        <!-- Notification Icon with Badge -->
        <button class="btn btn-link p-0 position-relative hover-icon" style="color: #6b7280; border: none; background: none;">
            <i class="bi bi-bell fs-4"></i>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="width: 10px; height: 10px;"></span>
        </button>

        <!-- User Profile with Dropdown -->
        <div class="dropdown">
            <button class="btn btn-link p-0 d-flex align-items-center gap-3 ps-4 border-start dropdown-toggle-custom" 
                    type="button" 
                    id="userDropdown" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false"
                    style="border-color: #f0f7ff !important; text-decoration: none; border: none; border-left: 1px solid #f0f7ff !important;">
                
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" 
                     style="width: 42px; height: 42px; background-color: #2c4594; font-size: 15px;">
                    OD
                </div>
                
                <div class="d-none d-md-block text-start" style="line-height: 1.3;">
                    <div class="fw-bold text-dark" style="font-size: 15px;">Oda Dink</div>
                    <div class="text-muted" style="font-size: 12px;">Super Admin</div>
                </div>

                <!-- Dropdown Arrow Icon -->
                <i class="bi bi-chevron-down text-muted ms-2" style="font-size: 12px;"></i>
            </button>

            <!-- Dropdown Menu -->
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" 
                aria-labelledby="userDropdown" 
                style="min-width: 200px; border-radius: 12px;">
                
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3" href="#" style="border-radius: 8px;">
                        <i class="bi bi-gear fs-5 text-muted"></i>
                        <span>Account Settings</span>
                    </a>
                </li>
                
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3" href="#" style="border-radius: 8px;">
                        <i class="bi bi-people fs-5 text-muted"></i>
                        <span>User Management</span>
                    </a>
                </li>
                
                <li><hr class="dropdown-divider my-2"></li>
                
                <li>
                    {{-- Tombol Logout (Memicu Form di bawah) --}}
                    <a class="dropdown-item d-flex align-items-center gap-3 py-2 px-3 text-danger" 
                       href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       style="border-radius: 8px;">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                        <span>Log Out</span>
                    </a>

                    {{-- Form Hidden untuk Logout (Wajib untuk method POST) --}}
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<style>
    /* Hover effect untuk icons tanpa buletan */
    .hover-icon {
        transition: all 0.2s ease;
    }
    
    .hover-icon:hover {
        color: #2c4594 !important;
        transform: scale(1.1);
    }

    /* Styling logo container */
    .logo-container {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Remove default button styles */
    .btn-link:focus,
    .btn-link:active {
        box-shadow: none !important;
        outline: none !important;
    }

    /* Custom Dropdown Toggle - Hide default arrow */
    .dropdown-toggle-custom::after {
        display: none !important;
    }

    /* Dropdown hover effect */
    .dropdown-toggle-custom {
        transition: all 0.2s ease;
    }

    .dropdown-toggle-custom:hover {
        background-color: #f9fafb !important;
        border-radius: 8px;
    }

    /* Dropdown menu items hover */
    .dropdown-item {
        transition: all 0.15s ease;
    }

    .dropdown-item:hover {
        background-color: #f3f4f6 !important;
        color: #2c4594 !important;
    }

    .dropdown-item:hover i {
        color: #2c4594 !important;
    }

    /* Dropdown menu animation */
    .dropdown-menu {
        animation: slideDown 0.2s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>