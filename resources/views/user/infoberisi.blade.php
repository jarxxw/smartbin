@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="text-center">Daftar Tempat Sampah Setengah (Berisi)</h3>
    <br>

    <table class="table table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Kode</th>
                <th>Lokasi</th>
                <!-- <th>Kapasitas</th> -->
                <th>Persen</th>
                <th>Status</th>
                <th>Petugas</th> <!-- Kolom baru -->
                <th>Update Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
                <tr>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <!-- <td>{{ $item->kapasitas }}</td> -->
                    <td>{{ $item->persen }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->penugasan->pengguna->nama ?? '-' }}</td> <!-- Nama petugas -->
                    <td>{{ $item->update_waktu }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">
                        Tidak ada tong yang tersedia
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
