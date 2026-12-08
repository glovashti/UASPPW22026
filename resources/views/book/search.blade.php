@extends('layout.master')

@section('content')
<div class="container mt-4">
    @if(count($books) > 0)
        <div class="alert alert-success">
            Ditemukan <strong>{{ $jumlah_buku }}</strong> data dengan kata kunci: <strong>{{ $cari }}</strong>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped table-hover align-middle border">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Harga</th>
                            <th>Tgl. Terbit</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $buku)
                        <tr>
                            <td>{{ ++$no }}</td>
                            <td class="fw-semibold">{{ $buku->judul }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                            <td>{{ $buku->tgl_terbit ? \Carbon\Carbon::parse($buku->tgl_terbit)->format('d/m/Y') : '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('book.edit', $buku->id) }}" class="btn btn-warning btn-sm me-1 text-white">Edit</a>
                                <form action="{{ route('book.destroy', $buku->id) }}" method="post" class="d-inline">
                                    @csrf
                                    <button onclick="return confirm('Yakin mau dihapus?')" type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">Menampilkan {{ $books->firstItem() }}-{{ $books->lastItem() }} dari {{ $jumlah_buku }} data</small>
                    {{ $books->onEachSide(0)->links() }}
                </div>
            </div>
        </div>

    @else
        <div class="alert alert-warning">
            <h5>Data dengan kata kunci "<strong>{{ $cari }}</strong>" tidak ditemukan.</h5>
            <a href="{{ route('book.index') }}" class="btn btn-warning mt-2">Kembali</a>
        </div>
    @endif

    <div class="mt-3">
        <a href="{{ route('book.index') }}" class="btn btn-secondary btn-sm">Kembali ke Data Buku</a>
    </div>
</div>
@endsection
