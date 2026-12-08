
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Statistik -->
<div class="row">

    <div class="col-lg-3 col-6">

        <div class="small-box bg-info">

            <div class="inner">
                <h3>150</h3>
                <p>Total Mahasiswa</p>
            </div>

            <div class="icon">
                <i class="fas fa-users"></i>
            </div>

            <a href="<?= base_url('profil') ?>" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>

        </div>

    </div>


    <div class="col-lg-3 col-6">

        <div class="small-box bg-success">

            <div class="inner">
                <h3>120</h3>
                <p>Mahasiswa Aktif</p>
            </div>

            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>

            <a href="#" class="small-box-footer">
                Informasi <i class="fas fa-arrow-circle-right"></i>
            </a>

        </div>

    </div>


    <div class="col-lg-3 col-6">

        <div class="small-box bg-warning">

            <div class="inner">
                <h3>25</h3>
                <p>Dosen</p>
            </div>

            <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>

            <a href="#" class="small-box-footer">
                Informasi <i class="fas fa-arrow-circle-right"></i>
            </a>

        </div>

    </div>


    <div class="col-lg-3 col-6">

        <div class="small-box bg-danger">

            <div class="inner">
                <h3>8</h3>
                <p>Program Studi</p>
            </div>

            <div class="icon">
                <i class="fas fa-book"></i>
            </div>

            <a href="#" class="small-box-footer">
                Informasi <i class="fas fa-arrow-circle-right"></i>
            </a>

        </div>

    </div>

</div>


<!-- Konten Dashboard -->
<div class="row">

    <!-- Informasi -->
    <div class="col-md-8">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-home mr-1"></i>
                    Selamat Datang
                </h3>

            </div>

            <div class="card-body">

                <h4>Dashboard Admin Mahasiswa</h4>

                <p>
                    Selamat datang di halaman Dashboard
                    Admin berbasis CodeIgniter 4 dan AdminLTE.
                </p>

                <p>
                    Website ini dibuat untuk menampilkan
                    informasi mahasiswa dengan tampilan
                    yang modern, sederhana, dan responsif.
                </p>

                <a href="<?= base_url('profil') ?>"
                   class="btn btn-primary">

                    <i class="fas fa-user mr-1"></i>
                    Lihat Profil Mahasiswa

                </a>

            </div>

        </div>

    </div>


    <!-- Profil Singkat -->
    <div class="col-md-4">

        <div class="card card-primary card-outline">

            <div class="card-body box-profile text-center">

                <img class="profile-user-img img-fluid img-circle"
                     src="<?= base_url('assets/img/user2-160x160.jpg') ?>"
                     alt="Foto Mahasiswa">

                <h3 class="profile-username mt-2">
                    Fikri
                </h3>

                <p class="text-muted">
                    Mahasiswa Sistem Informasi
                </p>

                <a href="<?= base_url('profil') ?>"
                   class="btn btn-primary btn-block">

                    <b>Lihat Profil</b>

                </a>

            </div>

        </div>

    </div>

</div>


<!-- Informasi Sistem -->
<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Informasi Sistem
                </h3>
            </div>

            <div class="card-body">

                <p>
                    Sistem Informasi Dashboard Mahasiswa
                    menggunakan framework CodeIgniter 4
                    dan template AdminLTE 3.
                </p>

                <span class="badge badge-success">
                    Sistem Aktif
                </span>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>
