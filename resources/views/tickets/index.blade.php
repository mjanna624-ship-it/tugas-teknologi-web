<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tiket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="d-flex justify-content-between align-items-center">
    <h3>Data Pembelian Tiket</h3>

    <a href="/tickets/create" class="btn btn-light">
        + Tambah Data
    </a>
</div>

        <div class="card-body">
            @if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pemesan</th>
                        <th>Tujuan</th>
                        <th>Jumlah Tiket</th>
                        <th>Harga</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($tickets as $ticket)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $ticket->nama_pemesan }}</td>
                        <td>{{ $ticket->tujuan }}</td>
                        <td>{{ $ticket->jumlah_tiket }}</td>
                        <td>Rp {{ number_format($ticket->harga) }}</td>
                        <td class="d-flex gap-2">

    <a href="/tickets/edit/{{ $ticket->id }}"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="/tickets/delete/{{ $ticket->id }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm">
            Hapus
        </button>

    </form>

</td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>