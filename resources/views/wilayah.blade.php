@extends('layouts.appa')

@section('content')
<div class="container mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Tambahkan Wilayah Baru</h2>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form tambah wilayah --}}
    <form action="{{ route('wilayah.store') }}" method="POST" class="bg-white p-6 rounded shadow mb-6">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Nama Kecamatan</label>
            <input type="text" name="nama_kecamatan" class="w-full border px-3 py-2 rounded" placeholder="Masukkan nama kecamatan" required>
        </div>

        <div id="kelurahan-container" class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Nama Kelurahan</label>

            {{-- Input pertama --}}
            <div class="flex items-center mb-2">
                <input type="text" name="nama_kelurahan[]" class="w-full border px-3 py-2 rounded" placeholder="Masukkan nama kelurahan" required>
                <button type="button" onclick="tambahKelurahanInput()" class="ml-2 bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600">+</button>
            </div>
        </div>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Simpan</button>
    </form>

    {{-- Tabel daftar wilayah --}}
    <h3 class="text-xl font-bold mb-2">Daftar Kecamatan & Kelurahan</h3>
    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-3 py-2">No</th>
                <th class="border px-3 py-2">Kecamatan</th>
                <th class="border px-3 py-2">Kelurahan</th>
                <th class="border px-3 py-2 w-20 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($kecamatans as $index => $kec)
        <tr>
            <td class="border px-3 py-2 text-center">{{ $index + 1 }}</td>
            <td class="border px-3 py-2 font-semibold">{{ $kec->nama_kecamatan }}</td>
            <td class="border px-3 py-2">
                <ul class="list-disc list-inside mb-2" id="kelurahan-list-{{ $kec->id_kecamatan }}">
                    @foreach ($kec->kelurahans as $kel)
                        <li class="flex justify-between items-center">
                            <span>{{ $kel->nama_kelurahan }}</span>
                            <button onclick="hapusKelurahan({{ $kel->id_kelurahan }})"
                                class="text-red-500 hover:text-red-700 text-sm ml-2">Hapus</button>
                        </li>
                    @endforeach
                </ul>

                {{-- Input tambah kelurahan baru --}}
                <div class="flex items-center">
                    <input type="text" id="kelurahan-baru-{{ $kec->id_kecamatan }}"
                           class="border rounded px-2 py-1 w-full"
                           placeholder="Tambah kelurahan baru...">
                    <button onclick="tambahKelurahan({{ $kec->id_kecamatan }})"
                            class="bg-blue-500 text-white px-3 py-1 ml-2 rounded hover:bg-blue-600">
                        Tambah
                    </button>
                </div>
            </td>
            <td class="border px-3 py-2 text-center">
                {{-- Tombol hapus kecamatan berbentuk bulat merah --}}
                <button onclick="hapusKecamatan({{ $kec->id_kecamatan }})"
                    class="bg-gradient-to-b from-red-500 to-red-700 text-white rounded-full p-2 shadow-md hover:shadow-lg hover:scale-110 transition-transform duration-200">
                    {{-- Ikon tong sampah putih --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V4h6v3m-7 4v7m4-7v7M5 7l1 13h12l1-13" />
                    </svg>
                </button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="border px-3 py-2 text-center text-gray-500">Belum ada data wilayah</td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Script --}}
<script>
function tambahKelurahan(idKecamatan) {
    const input = document.getElementById(`kelurahan-baru-${idKecamatan}`);
    const nama = input.value.trim();
    if (!nama) return alert('Nama kelurahan tidak boleh kosong.');

    fetch("{{ route('wilayah.tambahKelurahan') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            id_kecamatan: idKecamatan,
            nama_kelurahan: nama
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const list = document.getElementById(`kelurahan-list-${idKecamatan}`);
            const li = document.createElement('li');
            li.classList.add('flex', 'justify-between', 'items-center');
            li.innerHTML = `<span>${data.kelurahan.nama_kelurahan}</span>
                            <button onclick="hapusKelurahan(${data.kelurahan.id_kelurahan})"
                                class='text-red-500 hover:text-red-700 text-sm ml-2'>Hapus</button>`;
            list.appendChild(li);
            input.value = '';
        }
    })
    .catch(err => console.error(err));
}

function hapusKelurahan(idKelurahan) {
    if (!confirm('Yakin ingin menghapus kelurahan ini?')) return;

    fetch(`/wilayah/hapus-kelurahan/${idKelurahan}`, {
        method: "DELETE",
        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const buttons = document.querySelectorAll(`button[onclick="hapusKelurahan(${idKelurahan})"]`);
            buttons.forEach(btn => btn.closest('li').remove());
        }
    })
    .catch(err => console.error(err));
}

function hapusKecamatan(idKecamatan) {
    if (!confirm('Yakin ingin menghapus kecamatan dan semua kelurahannya?')) return;

    fetch(`/wilayah/hapus-kecamatan/${idKecamatan}`, {
        method: "DELETE",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(err => console.error(err));
}

function tambahKelurahanInput() {
    const container = document.getElementById("kelurahan-container");
    const div = document.createElement("div");
    div.className = "flex items-center mb-2";

    div.innerHTML = `
        <input type="text" name="nama_kelurahan[]" class="w-full border px-3 py-2 rounded" placeholder="Masukkan nama kelurahan" required>
        <button type="button" onclick="hapusInputKelurahan(this)" class="ml-2 bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">-</button>
    `;
    container.appendChild(div);
}

function hapusInputKelurahan(button) {
    button.parentElement.remove();
}
</script>
@endsection
