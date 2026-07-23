<?php

include 'config/koneksi.php';

header('Content-Type: application/json');

if (isset($_GET['action']) && $_GET['action'] == 'table_data') {

    $columns = [
        0 => 'id_mahasiswa',
        1 => 'nama',
        2 => 'prodi',
        3 => 'jk',
        4 => 'telepon',
        5 => 'id_mahasiswa'
    ];

    // Total data
    $querycount = mysqli_query(
        $db,
        "SELECT COUNT(id_mahasiswa) AS jumlah FROM mahasiswa"
    );

    $datacount = mysqli_fetch_assoc($querycount);

    $totalData = $datacount['jumlah'];
    $totalFiltered = $totalData;

    $limit = isset($_POST['length']) ? (int) $_POST['length'] : 10;
    $start = isset($_POST['start']) ? (int) $_POST['start'] : 0;

    $columnIndex = isset($_POST['order'][0]['column'])
        ? (int) $_POST['order'][0]['column']
        : 0;

    $order = $columns[$columnIndex];

    $dir = $_POST['order'][0]['dir'] ?? 'DESC';

    if (!in_array($dir, ['ASC', 'DESC'])) {
        $dir = 'DESC';
    }

    $search = $_POST['search']['value'] ?? '';

    if ($search == '') {

        $query = mysqli_query(
            $db,
            "SELECT id_mahasiswa, nama, prodi, jk, telepon
             FROM mahasiswa
             ORDER BY $order $dir
             LIMIT $limit OFFSET $start"
        );

    } else {

        $search = mysqli_real_escape_string($db, $search);

        $query = mysqli_query(
            $db,
            "SELECT id_mahasiswa, nama, prodi, jk, telepon
             FROM mahasiswa
             WHERE nama LIKE '%$search%'
             OR prodi LIKE '%$search%'
             OR jk LIKE '%$search%'
             OR telepon LIKE '%$search%'
             ORDER BY $order $dir
             LIMIT $limit OFFSET $start"
        );

        $querycount = mysqli_query(
            $db,
            "SELECT COUNT(id_mahasiswa) AS jumlah
             FROM mahasiswa
             WHERE nama LIKE '%$search%'
             OR prodi LIKE '%$search%'
             OR jk LIKE '%$search%'
             OR telepon LIKE '%$search%'"
        );

        $datacount = mysqli_fetch_assoc($querycount);

        $totalFiltered = $datacount['jumlah'];
    }

    $data = [];

    $no = $start + 1;

    while ($value = mysqli_fetch_assoc($query)) {

        $nestedData = [];

        $nestedData['no'] = $no;
        $nestedData['nama'] = $value['nama'];
        $nestedData['prodi'] = $value['prodi'];
        $nestedData['jk'] = $value['jk'];
        $nestedData['telepon'] = $value['telepon'];

        $nestedData['aksi'] = '
            <div class="text-center">

                <a href="detail-mahasiswa.php?id_mahasiswa=' . $value['id_mahasiswa'] . '"
                    class="btn btn-secondary btn-sm">
                    <i class="fas fa-eye"></i> Detail
                </a>

                <a href="ubah-mahasiswa.php?id_mahasiswa=' . $value['id_mahasiswa'] . '"
                    class="btn btn-success btn-sm">
                    <i class="fas fa-edit"></i> Ubah
                </a>

                <a href="hapus-mahasiswa.php?id_mahasiswa=' . $value['id_mahasiswa'] . '"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm(\'Yakin ingin menghapus mahasiswa?\')">
                    <i class="fas fa-trash-alt"></i> Hapus
                </a>

            </div>
        ';

        $data[] = $nestedData;

        $no++;
    }

    echo json_encode([
        'draw' => intval($_POST['draw'] ?? 0),
        'recordsTotal' => intval($totalData),
        'recordsFiltered' => intval($totalFiltered),
        'data' => $data
    ]);
}