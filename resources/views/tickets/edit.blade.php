<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tiket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3>Edit Data Tiket</h3>
        </div>

        <div class="card-body">

            <form action="/tickets/update/{{ $ticket->id }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Pemesan</label>

                    <input type="text"
                           name="nama_pemesan"
                           class="form-control"
                           value="{{ $ticket->nama_pemesan }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tujuan</label>

                    <input type="text"
                           name="tujuan"
                           class="form-control"
                           value="{{ $ticket->tujuan }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Tiket</label>

                    <input type="number"
                           name="jumlah_tiket"
                           class="form-control"
                           value="{{ $ticket->jumlah_tiket }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>

                    <input type="number"
                           name="harga"
                           class="form-control"
                           value="{{ $ticket->harga }}">
                </div>

                <button type="submit" class="btn btn-warning">
                    Update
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