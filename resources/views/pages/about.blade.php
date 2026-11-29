
@extends('layouts.master')

@section('content')
    <h2>About</h2>

    <div class="card mt-3">
        <div class="card-body">
            <h5 class="card-title">Data Mahasiswa</h5>

            <p>Nama: {{ $nama }}</p>
            <p>Kelas: {{ $kelas }}</p>
            <p>NIM: {{ $nim }}</p>
        </div>
    </div>
@endsection
