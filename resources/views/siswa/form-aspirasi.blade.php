@extends('siswa.layouts.templates')

@section('content')
  <div class="main-content">
    <div class="card">
        <h2 class="text-center mb-4">FORM PENGAJUAN ASPIRASI</h2>
        <P class="lead fst-italic">Isi data di bawah ini dengan benar!</P>
        <form action="{{ route('siswa.proses-tambah') }}" method="POST">
            @csrf
            <div class="row mb-3 d-flex align-items-center">
                <label for="nama_siswa" class="col-3">Nama Siswa</label>
                <div class="col-9">
                    <input class="form-control" type="text" name="nama_siswa" id=""
                        value="{{ auth()->user()->nama }}" disabled>
                </div>
            </div>
            <div class="row mb-3 d-flex align-items-center">
                <label for="kelas" class="col-3">Kelas</label>
                <div class="col-9">
                    <input class="form-control" type="text" name="kelas" id=""
                        value="{{ auth()->user()->siswa->kelas }}" disabled>
                </div>
            </div>
            <div class="row mb-3 d-flex align-items-center">
                <label for="kategori_id" class="col-3">Kategori</label>
                <div class="col-9">
                    <select class="form-control" type="text" name="kelas" id="">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategori as $item )
                            <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-3 d-flex align-items-center">
                <label for="isi" class="col-3">Isi Pesan</label>
                <div class="col-9">
                    <textarea name="isi" id="" rows="10" class="form-control"></textarea>
                </div>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i>Proses Ajuan</button>
                <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary" class="fas fa-close"><i></i>Cancel</a>
            </div>
        </form>
    </div>
  </div>
@endsection
