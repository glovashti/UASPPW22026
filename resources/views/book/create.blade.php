@extends('layout.master')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah Buku Baru</h5>
                </div>
                <div class="card-body">
                    <!-- TAMBAHAN MODUL (1): MENAMPILKAN PESAN ERROR VALIDASI -->
                    <!-- Kode ini untuk memunculkan peringatan kalau form diisi salah -->
                    @if (count($errors) > 0)
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="post" action="{{ route('book.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="judul">Judul Buku</label>
                            <input type="text" class="form-control" name="judul" id="judul"
                                placeholder="Masukkan judul buku" value="{{ old('judul') }}">
                        </div>

                        <div class="form-group">
                            <label for="penulis">Penulis</label>
                            <input type="text" class="form-control" name="penulis" id="penulis"
                                placeholder="Masukkan nama penulis" value="{{ old('penulis') }}">
                        </div>

                        <div class="form-group">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" class="form-control" name="harga" id="harga"
                                placeholder="Contoh: 75000" value="{{ old('harga') }}">
                        </div>

                        <div class="form-group">
                            <label for="tgl_terbit">Tgl. Terbit</label>
                            <!-- TAMBAHAN MODUL (2): DATEDPICKER DAN PLACEHOLDER -->
                            <!-- Ditambahkan class "datepicker" & placeholder="yyyy/mm/dd"    -->
                            <input type="text" id="tgl_terbit" name="tgl_terbit"
                                class="form-control datepicker" placeholder="yyyy/mm/dd"
                                value="{{ old('tgl_terbit') }}">
                        </div>

                        <div class="form-group mt-2">
                            <label for="cover">Cover Buku</label>
                            <input type="file" id="cover" name="cover" class="form-control">
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('book.index') }}" class="btn btn-secondary">← Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
