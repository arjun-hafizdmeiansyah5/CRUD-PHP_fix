<?php
session_start();

// 1. CEK AUTENTIKASI LOGIN
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Login dulu dong');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// 2. MEMBATASI HAK AKSES USER (Level 1: Admin, Level 2 / 3 sesuai role lu)
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2 && $_SESSION['level'] != 3) {
    echo "<script>
        alert('Perhatian anda tidak punya hak akses!');
        document.location.href = 'index.php';
    </script>";
    exit;
}

// ⚡ FIX 1: INCLUDE FILE APP/CONTROLLER BIAR FUNGSI select() SAMA $db KEBACA!
include 'config/app.php'; 

$title = "Daftar Mahasiswa";

/* =====================================================
   1. AMBIL DATA MAHASISWA
===================================================== */
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");


/* =====================================================
   2. AMBIL DATA UNTUK GRAFIK LINE
===================================================== */
// ⚡ FIX 2: LOWER(jk) LIKE '%laki%' Biar kebal huruf besar/kecil di DB
$query_grafik = mysqli_query($db, "SELECT prodi, 
    SUM(CASE WHEN LOWER(jk) LIKE '%laki%' THEN 1 ELSE 0 END) AS total_lakilaki,
    SUM(CASE WHEN LOWER(jk) LIKE '%perempuan%' THEN 1 ELSE 0 END) AS total_perempuan 
    FROM mahasiswa GROUP BY prodi");

$prodi_labels = [];
$data_laki = [];
$data_perempuan = [];

while ($row = mysqli_fetch_assoc($query_grafik)) {
    $prodi_labels[]   = $row['prodi'];
    $data_laki[]      = (int)$row['total_lakilaki'];
    $data_perempuan[] = (int)$row['total_perempuan'];
}

// Baru panggil layout header setelah semua query backend selesai
include 'layout/header.php';
?>

<!-- STANDAR LAYOUT ADMINLTE 3 -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-list-ul"></i> Data Mahasiswa
                    </h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            
            <!-- CARD GRAFIK LINE -->
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line"></i> Grafik Mahasiswa
                    </h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="grafikMahasiswa" style="min-height: 280px; height: 280px; max-height: 280px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>

            <!-- CARD TABEL MAHASISWA -->
            <div class="card">
                <div class="card-header pb-0 border-0">
                    <a href="tambah-mahasiswa.php" class="btn btn-primary mb-2">
                        <i class="fas fa-plus"></i> Tambah
                    </a>
                    <a href="download-excel-mahasiswa.php" class="btn btn-success mb-2">
                        <i class="fas fa-file-excel"></i> Download Excel
                    </a>
                    <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-2">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </a>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="serverside" class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Prodi</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Telepon</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $mahasiswa["nama"] ?></td>
                                        <td><?= $mahasiswa["prodi"] ?></td>
                                        <td><?= $mahasiswa["jk"] ?></td>
                                        <td><?= $mahasiswa["telepon"] ?></td>
                                        <td width="20%" class="text-center">
                                            <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> Detail</a>
                                            <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-success btn-sm"><i class="fas fa-edit"></i> Ubah</a>
                                            <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin Data Mahasiswa Akan Dihapus.?');"><i class="fas fa-trash-alt"></i> Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<?php include 'layout/footer.php'; ?>

<!-- ⚡ FIX 3: SCRIPT CHART.JS STANDAR ADMINLTE 3 -->
<<!-- SCRIPT CHART.JS PERSIS LOKASI SCREENSHOT LU -->
<script src="assets-template/plugins/chart.js/Chart.min.js"></script>
<script>
$(function () {
    var canvasMahasiswa = $('#grafikMahasiswa').get(0);
    if (canvasMahasiswa) {
        var ctx = canvasMahasiswa.getContext('2d');
        
        new Chart(ctx, {
            type: 'line', 
            data: {
                labels: <?= json_encode($prodi_labels); ?>,
                datasets: [
                    {
                        label: 'Laki-laki',
                        data: <?= json_encode($data_laki); ?>,
                        borderColor: '#007bff',          // Biru khas AdminLTE
                        backgroundColor: '#007bff',
                        pointBackgroundColor: '#007bff',
                        pointBorderColor: '#007bff',
                        pointRadius: 4,                  // Ukuran titik poin
                        pointHoverRadius: 6,
                        fill: false,                     // Garis lurus tanpa warna bawah
                        lineTension: 0                   // Garis lurus patah-patah (bukan lengkung)
                    },
                    {
                        label: 'Perempuan',
                        data: <?= json_encode($data_perempuan); ?>,
                        borderColor: '#fd7e14',          // Oranye khas AdminLTE
                        backgroundColor: '#fd7e14',
                        pointBackgroundColor: '#fd7e14',
                        pointBorderColor: '#fd7e14',
                        pointRadius: 4,                  // Ukuran titik poin
                        pointHoverRadius: 6,
                        fill: false,                     // Garis lurus tanpa warna bawah
                        lineTension: 0                   // Garis lurus patah-patah (bukan lengkung)
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: true,
                    position: 'top',                    // Legend di atas tengah persis gambar
                    labels: {
                        boxWidth: 40,
                        usePointStyle: false,
                        padding: 15
                    }
                },
                tooltips: {
                    enabled: true,
                    mode: 'index',
                    intersect: false
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display: true,
                            color: '#e9ecef'
                        },
                        ticks: {
                            fontColor: '#6c757d'
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            display: true,
                            color: '#e9ecef'
                        },
                        ticks: {
                            beginAtZero: true,
                            fontColor: '#6c757d'
                        }
                    }]
                }
            }
        });
    }
});
</script>