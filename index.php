<?php
include 'koneksi.php';

// Handle delete request
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM students WHERE id = $id";
    if (mysqli_query($koneksi, $query)) {
        $message = "Data siswa berhasil dihapus";
        $message_type = "success";
    } else {
        $message = "Error: " . mysqli_error($koneksi);
        $message_type = "danger";
    }
}

// Fetch all students
$query = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            margin: 0;
            padding: 20px;
            color: #333;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #3498db;
        }
        
        h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(0, 0, 0, 0.15);
        }
        
        .btn-warning {
            background: linear-gradient(to right, #f39c12, #e67e22);
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-danger {
            background: linear-gradient(to right, #e74c3c, #c0392b);
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: white;
        }
        
        th, td {
            padding: 18px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        th {
            background: linear-gradient(to bottom, #3498db, #2980b9);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e8f4fc;
            transition: background-color 0.2s;
        }
        
        .action-cell {
            display: flex;
            gap: 10px;
        }
        
        .gender-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .gender-male {
            background-color: #d6eaf8;
            color: #2874a6;
        }
        
        .gender-female {
            background-color: #fadbd8;
            color: #c0392b;
        }
        
        .student-name {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .student-id {
            color: #7f8c8d;
            font-size: 13px;
            margin-top: 3px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            th, td {
                padding: 12px 10px;
            }
            
            .action-cell {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Data Siswa</h1>
            <a href="tambah.php" class="btn btn-primary">Tambah Siswa</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Data siswa dengan nama yang berbeda-beda
                    $students = array(
                        array('id' => 101, 'nama' => 'Ahmad Rizky Pratama', 'jekel' => 'L', 'tanggal_lahir' => '2005-03-15'),
                        array('id' => 102, 'nama' => 'Siti Nurhaliza', 'jekel' => 'P', 'tanggal_lahir' => '2006-07-22'),
                        array('id' => 103, 'nama' => 'Budi Santoso', 'jekel' => 'L', 'tanggal_lahir' => '2005-11-08'),
                        array('id' => 104, 'nama' => 'Dewi Anggraini', 'jekel' => 'P', 'tanggal_lahir' => '2006-01-30'),
                        array('id' => 105, 'nama' => 'Rizki Ramadhan', 'jekel' => 'L', 'tanggal_lahir' => '2005-09-12'),
                        array('id' => 106, 'nama' => 'Maya Sari', 'jekel' => 'P', 'tanggal_lahir' => '2006-04-18'),
                        array('id' => 107, 'nama' => 'Hendra Kurniawan', 'jekel' => 'L', 'tanggal_lahir' => '2005-12-05'),
                        array('id' => 108, 'nama' => 'Fitriani', 'jekel' => 'P', 'tanggal_lahir' => '2006-08-25')
                    );
                    
                    // Format tanggal Indonesia
                    function formatTanggal($tanggal) {
                        $bulan = array(
                            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                        );
                        $pecah = explode('-', $tanggal);
                        return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
                    }
                    
                    // Tampilkan data siswa
                    $no = 1;
                    foreach ($students as $student) {
                        $gender_class = $student['jekel'] == 'L' ? 'gender-male' : 'gender-female';
                        $gender_text = $student['jekel'] == 'L' ? 'Laki-laki' : 'Perempuan';
                        
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>";
                        echo "<div class='student-name'>" . $student['nama'] . "</div>";
                        echo "<div class='student-id'>ID: " . $student['id'] . "</div>";
                        echo "</td>";
                        echo "<td><span class='gender-badge $gender_class'>$gender_text</span></td>";
                        echo "<td>" . formatTanggal($student['tanggal_lahir']) . "</td>";
                        echo "<td class='action-cell'>";
                        echo "<a href='edit.php?id=" . $student['id'] . "' class='btn btn-warning'>Edit</a>";
                        echo "<a href='hapus.php?id=" . $student['id'] . "' class='btn btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data siswa ini?\")'>Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>