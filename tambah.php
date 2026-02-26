<?php
require 'connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		$nim = $_POST['npm'];
		$nama = $_POST['nama'];
		$jurusan = $_POST['jurusan'];
		$sql = "INSERT INTO mahasiswa (npm, nama, jurusan) VALUES (?, ?, ?)";
		$stmt = $pdo->prepare($sql);
		if ($stmt->execute([$nim, $nama, $jurusan])) {
				header("Location: index.php");
				exit;
		}
}
?>

<!doctype html>
<html lang="id">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Tambah Mahasiswa</title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	</head>
	<body style="background:#f8f9fa">
		<nav class="navbar navbar-light bg-white border-bottom">
			<div class="container">
				<a class="navbar-brand fw-bold" href="index.php">Sistem Mahasiswa</a>
			</div>
		</nav>

		<main class="container my-4">
			<div class="card shadow-sm">
				<div class="card-body">
					<h5 class="card-title">Tambah Mahasiswa</h5>
					<form method="POST" action="">
						<div class="mb-3">
							<label class="form-label">NIM</label>
							<input type="text" name="npm" class="form-control" required>
						</div>
						<div class="mb-3">
							<label class="form-label">Nama</label>
							<input type="text" name="nama" class="form-control" required>
						</div>
						<div class="mb-3">
							<label class="form-label">Jurusan</label>
							<input type="text" name="jurusan" class="form-control" required>
						</div>
						<button type="submit" class="btn btn-primary">Simpan Data</button>
						<a href="index.php" class="btn btn-secondary ms-2">Batal</a>
					</form>
				</div>
			</div>
		</main>

		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
	</body>
</html>