<div class="nav-sidebar flex-column h-100 py-4 d-none d-lg-flex position-fixed">
    <div class="px-4 mb-5">
        <h3 class="font-serif-italic mb-0 text-white">MODERNA</h3>
        <span class="text-accent tracking-widest small text-uppercase fw-bold" style="font-size: 10px;">Officina</span>
    </div>

    <a href="client_dashboard.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'client_dashboard.php' ? 'active' : ''; ?>">
        <span>Dashboard</span>
    </a>
    
    <?php if($_SESSION['user_type'] === 'staff'): ?>
        <a href="staff_dashboard.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'staff_dashboard.php' ? 'active' : ''; ?>">
            <span>Interventi</span>
        </a>
        <a href="gestione_magazzino.php" class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'gestione_magazzino.php' ? 'active' : ''; ?>">
            <span>Magazzino</span>
        </a>
    <?php endif; ?>

    <div class="mt-auto px-4">
        <a href="logout.php" class="btn btn-outline-danger btn-sm w-100 border-0 opacity-75 hover-opacity-100">Esci</a>
    </div>
</div>
<div class="main-content-wrapper flex-grow-1 ms-lg-220">
    <header class="h-70px border-bottom border-secondary-subtle d-flex align-items-center justify-content-between px-4 py-3">
        <div class="small">
            <span class="text-secondary">Benvenuto,</span> 
            <span class="fw-medium"><?php echo $_SESSION['user_name']; ?></span>
        </div>
        <div class="badge bg-secondary bg-opacity-25 border border-secondary text-uppercase tracking-widest py-2 px-3 fw-bold" style="font-size: 9px;">
            <?php echo $_SESSION['user_type'] === 'staff' ? $_SESSION['user_role'] : 'Cliente'; ?>
        </div>
    </header>
    <style>
        .ms-lg-220 { margin-left: 0; }
        @media (min-width: 992px) {
            .ms-lg-220 { margin-left: 220px; }
        }
        .h-70px { height: 70px; }
    </style>
