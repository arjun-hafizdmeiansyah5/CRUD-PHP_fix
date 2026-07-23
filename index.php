<?php
session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Anda harus login terlebih dahulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

include 'config/app.php';

// KUNCI UTAMA: Hitung jumlah data dari masing-masing tabel di database lu
$jumlah_barang = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) as total FROM barang"))['total'];
$jumlah_mahasiswa = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) as total FROM mahasiswa"))['total'];
$jumlah_pegawai = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) as total FROM pegawai"))['total'];
$jumlah_akun = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) as total FROM akun"))['total'];

$title = 'Daftar Barang';

if (isset($_POST['filter'])) {
    $tgl_awal = $_POST['tgl_awal'] . ' 00:00:00';
    $tgl_akhir = $_POST['tgl_akhir'] . ' 23:59:59';

    // query filter data
    $data_barang = select("SELECT * FROM barang
        WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
        ORDER BY id_barang DESC");

    // agar pagination tidak error saat filter
    $jumlahHalaman = 1;
    $halamanAktif = 1;
} else {
    // query tampil data dengan pagination
    $jumlahDataPerHalaman = 5;
    $jumlahData = count(select("SELECT * FROM barang"));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
    $halamanAktif = (isset($_GET['halaman']) ? $_GET['halaman'] : 1);
    $awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

    $data_barang = select("SELECT * FROM barang
        ORDER BY id_barang DESC
        LIMIT $awalData, $jumlahDataPerHalaman");
}

include 'layout/header.php';
?>

<!-- 1. BUNGKUS UTAMA CONTENT WRAPPER (CUMA BOLEH ADA SATU DI SINI) -->
<div class="content-wrapper">

    <!-- CONTENT HEADER -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        Dashboard
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Data Barang</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT (DASHBOARD & TABEL) -->
    <section class="content">
        <div class="container-fluid">

            <!-- ==================== BAGIAN 4 BOX DASHBOARD ==================== -->
            <div class="row mb-4">
                <!-- 1. BOX DATA BARANG (Biru) -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= $jumlah_barang; ?></h3>
                            <p>Data Barang</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <a href="index.php" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- 2. BOX DATA MAHASISWA (Hijau) -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= $jumlah_mahasiswa; ?></h3>
                            <p>Data Mahasiswa</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <a href="mahasiswa.php" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- 3. BOX DATA PEGAWAI (Kuning) -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= $jumlah_pegawai; ?></h3>
                            <p>Data Pegawai</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <a href="pegawai.php" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- 4. BOX DATA AKUN (Merah) -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= $jumlah_akun; ?></h3>
                            <p>Data Akun</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <a href="crud-modal.php" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
            <!-- /.row box dashboard -->

            <!-- HTML Card untuk Grafik Barang -->
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar"></i> Grafik Jumlah Barang</h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="barChartBarang"
                            style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>

            <?php
            // Query ambil nama dan jumlah barang untuk disuntikkan ke JavaScript
            $query_barang = select("SELECT nama, jumlah FROM barang");
            $nama_barang = [];
            $jumlah_barang = [];

            foreach ($query_barang as $b) {
                $nama_barang[] = $b['nama'];
                $jumlah_barang[] = (int) $b['jumlah'];
            }
            ?>

            <!-- Script Inisialisasi Chart.js Barang -->
            <script src="assets-template/plugins/chart.js/Chart.min.js"></script>
            <script>
                $(function () {
                    var areaChartData = {
                        labels: <?= json_encode($nama_barang); ?>,
                        datasets: [
                            {
                                label: 'Jumlah Barang',
                                backgroundColor: [
                                    '#17a2b8', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#fd7e14', '#007bff'
                                ], // Array warna otomatis berganti tiap bar seperti gambar lu
                                borderColor: 'rgba(60,141,188,0.8)',
                                pointRadius: false,
                                pointColor: '#3b8bba',
                                pointStrokeColor: 'rgba(60,141,188,1)',
                                pointHighlightFill: '#fff',
                                pointHighlightStroke: 'rgba(60,141,188,1)',
                                data: <?= json_encode($jumlah_barang); ?>
                            }
                        ]
                    }

                    var barChartCanvas = $('#barChartBarang').get(0).getContext('2d')
                    var barChartData = $.extend(true, {}, areaChartData)

                    var barChartOptions = {
                        responsive: true,
                        maintainAspectRatio: false,
                        datasetFill: false,
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true
                                }
                            }]
                        }
                    }

                    new Chart(barChartCanvas, {
                        type: 'bar',
                        data: barChartData,
                        options: barChartOptions
                    })
                })
            </script>

            <!-- ==================== TABEL DATA BARANG ==================== -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tabel Data Barang</h3>
                        </div>
                        <div class="card-body">

                            <?php if ($_SESSION['level'] == '1' || $_SESSION['level'] == '2'): ?>
                                <a href="tambah-barang.php" class="btn btn-primary btn-sm mb-3">
                                    <i class="fas fa-plus"></i> Tambah
                                </a>
                                <button type="button" class="btn btn-success btn-sm mb-3" data-toggle="modal"
                                    data-target="#modalFilter">
                                    <i class="fas fa-filter"></i> Filter Data
                                </button>
                            <?php endif; ?>

                            <table id="example2" class="table table-bordered table-hover w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Barcode</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = (isset($awalData) ? $awalData : 0) + 1; ?>
                                    <?php foreach ($data_barang as $barang): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $barang['nama']; ?></td>
                                            <td><?= $barang['jumlah']; ?></td>
                                            <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                                            <td class="text-center">
                                                <img src="barcode.php?text=<?= $barang['barcode']; ?>" alt="Barcode"
                                                    style="width: 120px; height: 40px;">
                                                <br><?= $barang['barcode']; ?>
                                            </td>
                                            <td><?= $barang['tanggal']; ?></td>
                                            <td>
                                                <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                                                    class="btn btn-success btn-sm"><i class="fas fa-edit"></i> Ubah</a>
                                                <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus data barang?');"><i
                                                        class="fas fa-trash"></i> Hapus</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-end mt-3">
                                <nav>
                                    <ul class="pagination mb-0">
                                        <?php for ($i = 1; $i <= $jumlahHalaman; $i++): ?>
                                            <li class="page-item <?= ($i == $halamanAktif) ? 'active' : ''; ?>">
                                                <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                                            </li>
                                        <?php endfor; ?>
                                    </ul>
                                </nav>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row tabel -->

        </div>
    </section>
</div>

<!-- MODAL FILTER -->
<div class="modal fade" id="modalFilter" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title text-white"><i class="fas fa-search"></i> Filter Data</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tgl_awal">Tanggal Awal</label>
                        <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" name="filter" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>