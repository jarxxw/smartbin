@extends('layouts.app')

@section('content')
<div class="container">
   <h3 class="text-center">Daftar Tempat Sampah Setengah</h3>
    <br>

    <table class="table table-bordered">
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
            @foreach($data as $item)
                <tr>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kapasitas }}</td>
                    <td>{{ $item->persen }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->updated_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
