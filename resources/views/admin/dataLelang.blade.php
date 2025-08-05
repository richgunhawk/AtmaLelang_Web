@extends('admin.dashboardAdmin')

@section('content')
<div class="table-responsive">
    <!-- Tombol Tambah Data Lelang -->
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahLelangModal">
        <i class="fas fa-plus"></i> Tambah Data Lelang
    </button>
    <table class="table align-middle">
        <!-- Isi Tabel -->
        <thead>
            <tr>
                <th>No</th>
                <th>Id Barang</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                {{-- <th>Action</th> --}}
            </tr>
        </thead>
        <tbody>
            @forelse ($dataLelang as $dl)
            <tr>
                <td>{{ $dl->id }}</td>
                <td>{{ $dl->id_barang }}</td>
                <td>{{ $dl->barang->nama_barang }}</td>
                <td>{{ $dl->barang->harga_barang }}</td>
                <td>{{ $dl->barang->waktu_mulai }}</td>
                <td>{{ $dl->barang->waktu_selesai }}</td>
                <td></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Data kosong</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Data Lelang -->
<div class="modal fade" id="tambahLelangModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Data Lelang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahLelang">
                    <!-- Dropdown Nama Barang -->
                    <div class="mb-3">
                        <label for="id_barang" class="form-label">Nama Barang</label>
                        <select class="form-control" id="id_barang" name="id_barang">
                            <option value="">-- Pilih Barang --</option>
                            <!-- Option akan diisi dari fetch API -->
                        </select>
                    </div>
                    <!-- Tombol Simpan -->
                    <button type="submit" class="btn btn-success">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script Fetch API -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const dropdown = document.getElementById("id_barang");
    const token = localStorage.getItem("token");
    console.log("Token yang digunakan:", token);
    fetch("{{ url('/api/barang') }}", {
        method: "GET",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "Authorization": "Bearer " + localStorage.getItem("token") // Get token from local storage
        }
    })
    .then((response) => {
        if (!response.ok) {
            throw new Error('Network response was not ok ' + response.statusText);
        }
        return response.json();
    })
    .then((data) => {
        data.forEach((barang) => {
            console.log("Barang ID:", barang.id, "Nama Barang:", barang.nama_barang);
            const option = document.createElement("option");
            option.value = barang.id;
            option.textContent = barang.nama_barang;
            dropdown.appendChild(option);
        });
    })
    .catch((error) => {
        console.error("Error fetching barang:", error);
    });

    // Event Listener for Submit Form
    const form = document.getElementById("formTambahLelang");
    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = {
            id_barang: dropdown.value,
        };

        // POST data lelang to backend
        fetch("{{ url('/api/lelang') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "Authorization": "Bearer " + localStorage.getItem("token") // Include token in headers
            },
            body: JSON.stringify(formData),
        })
        .then((response) => response.json())
        .then((data) => {
            if (data.message) {
                alert(data.message); // Show success message
                location.reload(); // Refresh page
            }
        })
        .catch((error) => {
            console.error("Error saving lelang:", error);
            alert("Terjadi kesalahan!");
        });
    });
});
</script>
@endsection