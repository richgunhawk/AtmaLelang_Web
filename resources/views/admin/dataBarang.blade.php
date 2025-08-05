@extends('admin.dashboardAdmin')

<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

@section('content')
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr style="text-align: center">
                    <th style="background: #f3f3ff" scope="col">No</th>
                    <th style="background: #f3f3ff" scope="col">Id Barang</th>
                    <th style="background: #f3f3ff" scope="col">Gambar</th>
                    <th style="background: #f3f3ff" scope="col">Nama Barang</th>                    
                    <th style="background: #f3f3ff" scope="col">Deskripsi Barang</th>
                    <th style="background: #f3f3ff" scope="col">Harga</th>
                    <th style="background: #f3f3ff" scope="col">Kondisi</th>
                    <th style="background: #f3f3ff" scope="col">Waktu Lelang</th>
                    <th style="background: #f3f3ff" scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $barang)
                    <tr style="text-align: center">
                        <td style="background: #f3f3ff">{{ $loop->iteration }}</td>
                        <td style="background: #f3f3ff">
                            <img src="{{ asset('uploads/' . $barang->gambar_barang) }}" alt="Gambar Barang" width="200">
                        </td>
                        <td style="background: #f3f3ff">{{ $barang->id }}</td>
                        <td style="background: #f3f3ff">{{ $barang->nama_barang }}</td>
                        <td style="background: #f3f3ff">{{ $barang->deskripsi_barang }}</td>
                        <td style="background: #f3f3ff">Rp {{ number_format($barang->harga_barang, 0, ',', '.') }}</td>
                        <td style="background: #f3f3ff">{{ $barang->kondisi_barang }}</td>
                        <td style="background: #f3f3ff">{{ $barang->waktu_mulai }}</td>
                        <td style="background: #f3f3ff">
                            <button class="fa-regular fa-pen-to-square" style="color: white; background:#7386d5; padding: .3rem; border-radius: .5rem; font-size:.8rem; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#editModal{{ $barang->id }}"></button>
                            <button class="fa-regular fa-trash-can" style="color: white; background:#7386d5; padding: .3rem; border-radius: .5rem; font-size:.8rem; cursor: pointer;"data-bs-toggle="modal" data-bs-target="#deleteModal{{ $barang->id }}"></button>

                            {{-- Modal Edit --}}
                            <div class="modal fade" id="editModal{{ $barang->id }}" aria-hidden="true" aria-labelledby="editModalLabel{{ $barang->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel{{ $barang->id }}">Edit Data Barang</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('api.admin.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body" style="text-align: left; font-weight: bold">
                                                {{-- Nama Barang --}}
                                                <div class="mb-3">
                                                    <label for="nama_barang{{ $barang->id }}" class="form-label">Nama Barang</label>
                                                    <input type="text" class="form-control" id="nama_barang{{ $barang->id }}" value="{{ $barang->nama_barang }}" required>
                                                </div>

                                                {{-- Deskripsi Barang --}}
                                                <div class="mb-3">
                                                    <label for="deskripsi_barang{{ $barang->id }}" class="form-label">Deskripsi</label>
                                                    <textarea class="form-control" id="deskripsi_barang{{ $barang->id }}" rows="3">{{ $barang->deskripsi_barang }}</textarea>
                                                </div>

                                                {{-- Harga Barang --}}
                                                <div class="mb-3">
                                                    <label for="harga_barang{{ $barang->id }}" class="form-label">Harga</label>
                                                    <input type="number" class="form-control" id="harga_barang{{ $barang->id }}"
                                                        value="{{ $barang->harga_barang }}" required>
                                                </div>

                                                {{-- Kondisi Barang --}}
                                                <div class="mb-3">
                                                    <label for="kondisi_barang{{ $barang->id }}" class="form-label">Kondisi</label>
                                                    <select class="form-select" id="kondisi_barang{{ $barang->id }}">
                                                        <option value="Sangat Baik" {{ $barang->kondisi_barang == 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                                                        <option value="Baik" {{ $barang->kondisi_barang == 'Baik' ? 'selected' : '' }}>Baik</option>
                                                        <option value="Normal" {{ $barang->kondisi_barang == 'Normal' ? 'selected' : '' }}>Normal</option>
                                                        <option value="Lecet Pemakaian" {{ $barang->kondisi_barang == 'Lecet Pemakaian' ? 'selected' : '' }}>Lecet Pemakaian</option>
                                                        <option value="Rusak" {{ $barang->kondisi_barang == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                                    </select>
                                                </div>

                                                {{-- Waktu Mulai Lelang --}}
                                                <div class="mb-3">
                                                    <label for="waktu_mulai{{ $barang->id }}" class="form-label">Waktu Mulai Lelang</label>
                                                    <input type="datetime-local" class="form-control" id="waktu_mulai{{ $barang->id }}" value="{{ $barang->waktu_mulai }}">
                                                </div>

                                                {{-- Waktu Selesai Lelang --}}
                                                <div class="mb-3">
                                                    <label for="waktu_selesai{{ $barang->id }}" class="form-label">Waktu Selesai Lelang</label>
                                                    <input type="datetime-local" class="form-control" id="waktu_selesai{{ $barang->id }}" value="{{ $barang->waktu_selesai }}">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary" style="color: white; background:#7386d5;" onclick="updateBarang({{ $barang->id }})">Simpan</button>
                                                </div>                                                
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Delete --}}
                            <div class="modal fade" id="deleteModal{{ $barang->id }}" aria-hidden="true"
                                aria-labelledby="deleteModalLabel{{ $barang->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="deleteModalLabel{{ $barang->id }}">
                                                Hapus Data Barang
                                            </h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah Anda yakin ingin menghapus {{ $barang->nama_barang }}?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger" onclick="deleteBarang({{ $barang->id }})">Hapus</button>
                                            <button class="btn btn-primary" style="color: white; background:#7386d5;" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <p>Data kosong</p>
                @endforelse

            </tbody>
        </table>
    </div>

    <script>
        const token = localStorage.getItem('token');
        console.log("Token:", token);

        function deleteBarang(id) {
            if (!token) {
                Toastify({
                    text: "⚠️ Anda harus login sebagai admin untuk menghapus barang!",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "#FFC107",
                    },
                }).showToast();
                return;
            }

            fetch(`/api/admin/barang/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.message) {
                        Toastify({
                            text: data.message,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: {
                                background: "#4CAF50",
                            },
                        }).showToast();
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        Toastify({
                            text: "🚫 Terjadi kesalahan, coba lagi.",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: {
                                background: "#FF4B2B",
                            },
                        }).showToast();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Toastify({
                        text: "❌ Gagal menghapus barang.",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "#FF4B2B",
                        },
                    }).showToast();
                });
        }

        function updateBarang(id) {
            if (!token) {
                Toastify({
                    text: "⚠️ Anda harus login sebagai admin untuk mengupdate barang!",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "#FFC107",
                    },
                }).showToast();
                return;
            }

            const nama = document.getElementById(`nama_barang${id}`).value;
            const harga = document.getElementById(`harga_barang${id}`).value;
            const kondisi = document.getElementById(`kondisi_barang${id}`).value;
            const deskripsi = document.getElementById(`deskripsi_barang${id}`).value;
            const waktuMulai = document.getElementById(`waktu_mulai${id}`).value;
            const waktuSelesai = document.getElementById(`waktu_selesai${id}`).value;

            const data = {
                nama_barang: nama,
                harga_barang: harga,
                kondisi_barang: kondisi,
                deskripsi_barang: deskripsi,
                waktu_mulai: waktuMulai,      
                waktu_selesai: waktuSelesai
            };

            fetch(`/api/admin/barang/${id}`, {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    Toastify({
                        text: data.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "#4CAF50",
                        },
                    }).showToast();
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    Toastify({
                        text: "🚫 Terjadi kesalahan, coba lagi.",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "#FF4B2B",
                        },
                    }).showToast();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Toastify({
                    text: "❌ Gagal mengupdate barang.",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "#FF4B2B",
                    },
                }).showToast();
            });
        }
    </script>
@endsection