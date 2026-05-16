<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tiket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Tambah Data Tiket</h3>
        </div>

        <div class="card-body">
            @if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

            <form action="/tickets/store" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Pemesan</label>

                    <input type="text" name="nama_pemesan" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tujuan</label>

                    <input type="text" name="tujuan" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Tiket</label>

                    <input type="number" name="jumlah_tiket" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>

                    <input type="number" name="harga" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <a href="/tickets" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>