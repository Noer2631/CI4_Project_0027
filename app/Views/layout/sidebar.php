
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Logo -->
    <a href="<?= base_url('dashboard') ?>" class="brand-link">
        <i class="fas fa-graduation-cap ml-3 mr-2"></i>
        <span class="brand-text font-weight-light">
            CI4 AdminLTE
        </span>
    </a>

    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">
                <img src="<?= base_url('assets/img/user2-160x160.jpg') ?>"
                     class="img-circle elevation-2"
                     alt="Foto Profil">
            </div>

            <div class="info">
                <a href="<?= base_url('profil') ?>" class="d-block">
                    Fikri
                </a>
            </div>

        </div>

        <!-- Navigation -->
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                <!-- Dashboard -->
                <li class="nav-item">

                    <a href="<?= base_url('dashboard') ?>"
                       class="nav-link <?= ($active ?? '') == 'dashboard' ? 'active' : '' ?>">

                        <i class="nav-icon fas fa-tachometer-alt"></i>

                        <p>Dashboard</p>

                    </a>

                </li>

                <!-- Profil -->
                <li class="nav-item">

                    <a href="<?= base_url('profil') ?>"
                       class="nav-link <?= ($active ?? '') == 'profil' ? 'active' : '' ?>">

                        <i class="nav-icon fas fa-user"></i>

                        <p>Profil Mahasiswa</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>
