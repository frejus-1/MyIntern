<aside class="sidebar d-flex flex-column shadow-sm" id="adminSidebar">
    <div class="logo-section p-4">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <div class="logo-icon-box">
                    <i data-lucide="graduation-cap" class="text-white" size="22"></i>
                </div>
                <span class="logo-text">MyIntern</span>
            </a>
            <button class="btn d-lg-none p-0 text-muted" id="closeAdminSidebar">
                <i data-lucide="x" size="24"></i>
            </button>
        </div>
    </div>

    <nav class="nav-menu flex-grow-1 px-3">
        <div class="nav-label small text-uppercase text-muted mb-3 px-2"
            style="font-size: 0.65rem; letter-spacing: 1px; font-weight: 700;">Menu Principal</div>

        <a href="/dashboard" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard" size="20"></i>
            <span>Retour Dashboard</span>
        </a>

        @if (auth()->check() && auth()->user()->role === 'admin')
            <a href="/admin/dashboard" class="nav-item {{ request()->is('admin/*') ? 'active' : '' }}">
                <i data-lucide="shield-check" size="20"></i>
                <span>Administration</span>
            </a>
        @endif
    </nav>

    <div class="sidebar-footer p-3 mt-auto border-top">
        @auth
        <div class="user-card d-flex align-items-center gap-2 mb-3 px-2">
            <div class="avatar-circle">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="user-info overflow-hidden">
                <div class="small fw-bold text-dark text-truncate">{{ auth()->user()->name }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.7rem; text-transform: capitalize;">
                    {{ auth()->user()->role }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button w-100 border-0 d-flex align-items-center gap-2">
                <i data-lucide="log-out" size="18"></i>
                <span>Déconnexion</span>
            </button>
        </form>
        @endauth
    </div>

</aside>

<div class="sidebar-overlay" id="adminOverlay"></div>

<style>
    :root {
        --sidebar-width: 280px;
        --primary: #6366f1;
        --primary-light: rgba(99, 102, 241, 0.1);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Structure Sidebar */
    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        background: #ffffff;
        border-right: 1px solid #e2e8f0;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 1100;
        transition: var(--transition);
    }

    /* Logo Icon Box (Gradient identique à l'autre version) */
    .logo-icon-box {
        background: linear-gradient(135deg, #6366f1, #a855f7);
        padding: 8px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
    }

    .logo-text {
        font-weight: 800;
        font-size: 1.1rem;
        color: #1e293b;
        letter-spacing: -0.5px;
    }

    /* Navigation Items */
    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #64748b;
        text-decoration: none !important;
        font-weight: 600;
        border-radius: 12px;
        transition: var(--transition);
        margin-bottom: 4px;
    }

    .nav-item:hover {
        background-color: #f8fafc;
        color: var(--primary);
        transform: translateX(4px);
    }

    .nav-item.active {
        background-color: var(--primary-light);
        color: var(--primary);
    }

    /* User Card & Avatar */
    .avatar-circle {
        width: 38px;
        height: 38px;
        background: var(--primary);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.1);
    }

    .logout-button {
        background: #fff1f2;
        color: #e11d48;
        padding: 12px 16px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        transition: var(--transition);
        justify-content: center;
    }

    .logout-button:hover {
        background: #ffe4e6;
        color: #be123c;
    }

    /* Responsive Mobile */
    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            z-index: 1050;
        }

        .sidebar-overlay.show {
            display: block;
        }
    }
</style>

<script>
    // Initialisation
    lucide.createIcons();

    const adminSidebar = document.getElementById('adminSidebar');
    const adminOverlay = document.getElementById('adminOverlay');
    const closeBtn = document.getElementById('closeAdminSidebar');

    // On suppose qu'un bouton avec l'ID "menuToggle" existe sur votre page admin
    const openBtn = document.getElementById('menuToggle');

    function toggleAdminMenu() {
        adminSidebar.classList.toggle('show');
        adminOverlay.classList.toggle('show');
    }

    if (openBtn) openBtn.onclick = toggleAdminMenu;
    if (closeBtn) closeBtn.onclick = toggleAdminMenu;
    if (adminOverlay) adminOverlay.onclick = toggleAdminMenu;
</script>
