@extends('layout.master')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold text-primary">Data Buku</h4>
            <div class="d-flex gap-2">
                {{-- Form Search --}}
                <form action="{{ route('book.search') }}" method="GET" class="d-flex">
                    <input type="text" name="kata" class="form-control form-control-sm me-1"
                        placeholder="Cari judul/penulis..." style="width: 200px;">
                    <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
                </form>
                <a href="{{ route('book.create') }}" class="btn btn-primary btn-sm">+ Tambah Buku</a>
            </div>
        </div>
        <div class="card-body">
            @if(session('pesan'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('pesan') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            {{-- Ringkasan Statistik (Count & Sum) --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="alert alert-light border mb-0">
                        <strong>Total Buku:</strong> {{ $totalBuku }} buku
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-light border mb-0">
                        <strong>Total Nilai Harga Buku:</strong> Rp {{ number_format($totalHarga, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle border">
                    <thead class="table-primary">
                        <tr>
                            <th>
                                <a href="{{ route('book.index', ['sort' => 'id', 'direction' => ($sort == 'id' && $direction == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                    ID
                                </a>
                            </th>
                            <th>Cover</th>
                            <th>
                                <a href="{{ route('book.index', ['sort' => 'judul', 'direction' => ($sort == 'judul' && $direction == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                    Judul Buku
                                </a>
                            </th>
                            <th>Penulis</th>
                            <th>
                                <a href="{{ route('book.index', ['sort' => 'harga', 'direction' => ($sort == 'harga' && $direction == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                    Harga
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('book.index', ['sort' => 'tgl_terbit', 'direction' => ($sort == 'tgl_terbit' && $direction == 'asc') ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                    Tgl. Terbit
                                </a>
                            </th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td>
                                @if($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" width="50" class="rounded">
                                @else
                                    <span class="text-muted small">No Cover</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $book->judul }}</td>
                            <td>{{ $book->penulis }}</td>
                            <td>Rp {{ number_format($book->harga, 0, ',', '.') }}</td>
                            <td>{{ $book->tgl_terbit ? \Carbon\Carbon::parse($book->tgl_terbit)->format('d/m/Y') : '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('book.edit', $book->id) }}" class="btn btn-warning btn-sm me-1 text-white">Edit</a>
                                <form action="{{ route('book.destroy', $book->id) }}" method="post" class="d-inline">
                                    @csrf
                                    <button onclick="return confirm('Yakin mau dihapus?')" type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $books->firstItem() }}-{{ $books->lastItem() }} dari {{ $books->total() }} data
            </small>
            {{ $books->onEachSide(0)->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
