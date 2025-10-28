@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Halo, {{ Auth::user()->name }} 👋</h5>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>


<!-- Tombol Logout -->
<div class="text-end mb-3">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <h1>📚 Data Buku</h1>
    </div>
    <div class="col-md-6 text-end">
        <!-- SOAL 5: Pencarian Judul -->
        <form method="GET" action="{{ url('/buku') }}" class="d-flex">
            <input type="text" name="cari" class="form-control me-2" placeholder="Cari judul..." value="{{ request('cari') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>
</div>

<!-- SOAL 3: Filter Penulis -->
<form method="GET" action="{{ url('/buku') }}" class="mb-3">
    <div class="input-group">
        <label class="input-group-text">Pilih Penulis</label>
        <select name="penulis" class="form-select" onchange="this.form.submit()">
            <option value="all">Semua Penulis</option>
            @foreach ($penulis_list as $p)
                <option value="{{ $p }}" {{ request('penulis') == $p ? 'selected' : '' }}>
                    {{ $p }}
                </option>
            @endforeach
        </select>
    </div>
</form>

@if($data_buku->isEmpty())
    <div class="alert alert-warning">⚠️ Hasil pencarian tidak ditemukan.</div>
@endif

<!-- Tabel Data Buku -->
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Harga</th>
                <th>Tgl Terbit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data_buku as $index => $buku)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>Rp {{ number_format($buku->harga, 0, ',', '.') }}</td>
                <td>{{ $buku->tgl_terbit }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Statistik Buku -->
<h3 class="mt-4">📊 Statistik Buku</h3>
<div class="row g-3">
    <div class="col-md-3">
        <div class="stat-card">
            <div>Total Buku</div>
            <div class="stat-value">{{ $jumlah }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div>Total Harga</div>
            <div class="stat-value">Rp {{ number_format($total_harga, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div>Harga Tertinggi</div>
            <div class="stat-value">Rp {{ number_format($harga_max, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div>Harga Terendah</div>
            <div class="stat-value">Rp {{ number_format($harga_min, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- 5 Buku Terbaru -->
<h3 class="mt-5">✨ 5 Buku Terbaru</h3>
<ul class="list-group latest-books shadow-sm">
    @foreach ($buku_terbaru as $bt)
        <li class="list-group-item d-flex justify-content-between">
            <span>{{ $bt->judul }}</span>
            <small class="text-muted">{{ $bt->penulis }}</small>
        </li>
    @endforeach
</ul>
@endsection
