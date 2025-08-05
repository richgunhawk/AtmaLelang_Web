@extends('detailProfile')

@section('title', 'Edit Profile')

@section('content')
<div class="container-fluid mt-5">
    <h2>Edit Profile</h2>
    <form id="update-profile-form">
        <div class="inputForm">
            <label for="username"><i class="ph-bold ph-user"></i><strong>Username</strong></label>
            <br> 
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="inputForm">
            <label for="email"><i class="ph-bold ph-envelope"></i><strong>Email</strong></label>
            <br> 
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="inputForm">
            <label for="phone"><i class="bi bi-telephone"></i><strong>Nomor Telepon</strong></label>
            <br> 
            <input type="tel" class="form-control" id="phone" name="no_telp" required>
        </div>
        <div class="inputForm">
            <label for="address"><i class="ph-bold ph-house"></i><strong>Alamat</strong></label>
            <br> 
            <input type="text" class="form-control" id="address" name="alamat" required style="height:120px; border-radius:20px;">
        </div>
        <div class="form-group text-right" style="display: flex; justify-content: flex-end; margin-top: 25px; margin-right: 110px;">
            <button type="button" class="btn" id="save-btn">Save</button>
        </div>
    </form>
</div>

<style>
    body {
        background-color: #f0f0f0;
        font-family: 'Poppins', sans-serif;
        font-size: 16px; 
    }

    h2 {
        color: #8576FF;
        margin-top: 30px;
    }
    
    form {
        margin-top: 25px;
    }

    .inputForm label i {
        margin-right: 10px;
    }

    .inputForm {
        margin-top: 25px;
    }

    .form-control {
        margin-top: 5px;
        border: 2px solid #8576FF;
        background-color: #f0f0f0;
        border-radius: 50px;
        transition: border-color 0.3s, background-color 0.3s;
        font-size: 14px;
        height: 40px; 
        padding-left: 15px;
        width: 90%; 
    }

    .form-control:focus {
        background-color: #ffffff;
        animation: inputAnimation 0.3s;
    }

    .btn {
        width: 120px;
        height: 40px;
        border: none;
        border-radius: 50px;
        background: #8576FF;
        color: #fff;
        font-weight: 600;
        margin: 10px 0;
        text-transform: uppercase;
        cursor: pointer;
    }

    .btn:hover {
        background: #6b60c4;
    }

    @keyframes inputAnimation {
        0% { transform: scale(1); }
        100% { transform: scale(1.02); }
    }

    @media (max-width: 576px) {
        .form-control {
            height: 35px;
        }

        h2 {
            font-size: 1.5em;
        }

        .btn {
            width: 100%;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const token = localStorage.getItem('token'); // Ambil token dari localStorage
        if (!token) {
            Toastify({
                text: "🚫 Anda belum login. Silakan login terlebih dahulu.",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "#FF4B2B", // Warna merah
                }
            }).showToast();
            window.location.href = '/loginAPI'; // Redirect ke halaman login
            return;
        }

        // Panggil API untuk mendapatkan data pengguna
        fetch('/api/user/profile', {
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json',
            },
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data pengguna.');
            }
            return response.json();
        })
        .then(data => {
            if (data.pengguna) {
                // Isi form dengan data pengguna yang didapatkan
                document.getElementById('username').value = data.pengguna.username;
                document.getElementById('email').value = data.pengguna.email;
                document.getElementById('phone').value = data.pengguna.no_telp;
                document.getElementById('address').value = data.pengguna.alamat;
            } else {
                Toastify({
                    text: "🚫 Gagal Mendapatkan Data Pengguna!",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "#FF4B2B",
                    }
                }).showToast();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Toastify({
                text: "🚫 Terjadi Kesalahaan Saat Memuat Data Pengguna!",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "#FF4B2B",
                }
            }).showToast();
        });

        // Tangani form submit untuk update profil
        const form = document.getElementById('update-profile-form');
        const saveButton = document.getElementById('save-btn');
        
        saveButton.addEventListener('click', function () {
            const formData = new FormData(form);

            // Validasi data jika diperlukan
            if (!formData.get('username') || !formData.get('email') || !formData.get('no_telp') || !formData.get('alamat')) {
                Toastify({
                    text: "🚫 Semua Field Harus Diisi!",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "#FF4B2B",
                    }
                }).showToast();
                return;
            }

            fetch('/api/user/profile', {
                method: 'PUT',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    username: formData.get('username'),
                    email: formData.get('email'),
                    no_telp: formData.get('no_telp'),
                    alamat: formData.get('alamat'),
                    password: formData.get('password'),  // Jika password diubah
                    password_confirmation: formData.get('password_confirmation')
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.message) {
                    Toastify({
                        text: `✅ ${data.message}`,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "#4CAF50", 
                        }
                    }).showToast();
                } else {
                     q({
                        text: `🚫 Terjadi Kesalahan!`,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "#FF4B2B",
                        }
                    }).showToast();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Toastify({
                    text: "🚫 Terjadi Kesalahaan Saat Memperbaharui Profil!",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "#FF4B2B",
                    }
                }).showToast();
            });
        });
    });
</script>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
@endsection
