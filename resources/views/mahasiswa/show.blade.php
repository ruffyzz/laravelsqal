@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0"><i class="bi bi-person-badge"></i> Detail Mahasiswa</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center mb-3">
                @if($mahasiswa->foto)
                    <img src="{{ asset('storage/public/foto_mahasiswa/'.$mahasiswa->foto) }}" 
                         class="img-thumbnail" width="200">
                @else
                    <img src="{{ asset('storage/public/foto_mahasiswa/default.png') }}" 
                         class="img-thumbnail" width="200">
                @endif
            </div>
            <div class="col-md-9">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">NIM</th>
                        <td>: {{ $mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>: {{ $mahasiswa->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>: {{ $mahasiswa->jurusan }}</td>
                    </tr>
                    <tr>
                        <th>Tempat Lahir</th>
                        <td>: {{ $mahasiswa->tempat_lahir }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>: {{ $mahasiswa->tanggal_lahir->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Umur</th>
                        <td>: {{ $mahasiswa->hitungUmur() }} Tahun</td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td>: {{ $mahasiswa->no_hp }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: {{ $mahasiswa->email }}</td>
                    </tr>
                    <tr>
                        <th>Alamat Tinggal</th>
                        <td>: {{ $mahasiswa->alamat_tinggal }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>: {{ $mahasiswa->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diupdate</th>
                        <td>: {{ $mahasiswa->updated_at->format('d F Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <div>
                <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection