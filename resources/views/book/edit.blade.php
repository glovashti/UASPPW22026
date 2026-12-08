@extends('layout.master')

@section('content')
<div class="container mt-4" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h4 class="mb-0">Edit Buku</h4>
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

            <form method="post" action="{{ route('book.update', $book->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="{{ $book->judul }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="{{ $book->penulis }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="{{ $book->harga }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tgl. Terbit</label>
                    <input type="date" name="tgl_terbit" class="form-control" value="{{ $book->tgl_terbit }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Cover Buku</label>
                    <input type="file" name="cover" class="form-control">
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('book.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
