@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Daftar Tempat Sampah {{ ucfirst($status) }}</h2>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-primary">
            <tr>
                <th>Kode</th>
                <th>Lokasi</th>
                <th>Kapasitas</th>
                <th>Persen</th>
                <th>Status</th>
                <th>Update Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tongs as $tong)
                <tr>
                    <td>{{ $tong->kode }}</td>
                    <td>{{ $tong->lokasi }}</td>
                    <td>{{ $tong->kapasitas }}</td>
                    <td>{{ $tong->persen }}</td>
                    <td>{{ $tong->status }}</td>
                    <td>{{ $tong->updated_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data tong sampah dengan status {{ $status }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
