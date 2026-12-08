
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">

    <!-- Foto dan Identitas -->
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

                <ul class="list-group list-group-unbordered mb-3 text-left">

                    <li class="list-group-item">
                        <b>NIM</b>
                        <span class="float-right">
                            25.230.0027
                        </span>
                    </li>

                    <li class="list-group-item">
                        <b>Semester</b>
                        <span class="float-right">
                            3
                        </span>
                    </li>

                    <li class="list-group-item">
                        <b>Status</b>
                        <span class="float-right badge badge-success">
                            Aktif
                        </span>
                    </li>

                </ul>

                <a href="<?= base_url('dashboard') ?>"
                   class="btn btn-primary btn-block">

                    Kembali ke Dashboard

                </a>

            </div>

        </div>

    </div>


    <!-- Informasi Mahasiswa -->
    <div class="col-md-8">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-user mr-1"></i>
                    Data Profil Mahasiswa
                </h3>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <tr>
                        <th width="35%">Nama Lengkap</th>
                        <td>Nur Fatih AlFikri</td>
                    </tr>

                    <tr>
                        <th>NIM</th>
                        <td>25.230.0027</td>
                    </tr>

                    <tr>
                        <th>Program Studi</th>
                        <td>Sistem Informasi</td>
                    </tr>

                    <tr>
                        <th>Fakultas</th>
                        <td>Teknologi Informasi</td>
                    </tr>

                    <tr>
                        <th>Perguruan Tinggi</th>
                        <td>Institut Widya Pratama</td>
                    </tr>

                    <tr>
                        <th>Semester</th>
                        <td>3</td>
                    </tr>

                    <tr>
                        <th>Status Mahasiswa</th>
                        <td>
                            <span class="badge badge-success">
                                Aktif
                            </span>
                        </td>
                    </tr>

                </table>

            </div>

        </div>


        <!-- Tentang Mahasiswa -->
        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-address-card mr-1"></i>
                    Tentang Mahasiswa
                </h3>

            </div>

            <div class="card-body">

                <p>
                    Mahasiswa Program Studi Sistem Informasi
                    Institut Widya Pratama.
                </p>

                <p>
                    Memiliki ketertarikan pada bidang teknologi
                    informasi, pengembangan website,
                    dan pengolahan data.
                </p>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>
