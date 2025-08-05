@extends('detailProfile')

@section('title', 'Change Password')

@section('content')
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<div class="container-fluid mt-5">
    <form>
        <h2>Change Password</h2>
        <!-- Old Password -->
        <div class="inputForm">
            <label for="oldPassword"><i class="ph-bold ph-lock"></i><strong>Old Password</strong></label>
            <br> 
            <div class="position-relative">
                <input type="password" class="form-control" id="oldPassword" placeholder="Enter old password" required>
                <i class="bi bi-eye-slash toggle-password" id="toggleOldPassword" style="cursor: pointer;"></i>
            </div>
        </div>

        <!-- New Password -->
        <div class="inputForm">
            <label for="newPassword"><i class="ph-bold ph-lock"></i><strong>New Password</strong></label>
            <br> 
            <div class="position-relative">
                <input type="password" class="form-control" id="newPassword" placeholder="Enter new password" required>
                <i class="bi bi-eye-slash toggle-password" id="toggleNewPassword" style="cursor: pointer;"></i>
            </div>
        </div>

        <!-- Re-enter New Password -->
        <div class="inputForm">
            <label for="reenterPassword"><i class="ph-bold ph-lock"></i><strong>Re-enter New Password</strong></label>
            <br> 
            <div class="position-relative">
                <input type="password" class="form-control" id="reenterPassword" placeholder="Re-enter new password" required>
                <i class="bi bi-eye-slash toggle-password" id="toggleReenterPassword" style="cursor: pointer;"></i>
            </div>
        </div>

        <div class="form-group text-right" style="display: flex; justify-content: flex-end; margin-top: 25px; margin-right: 110px;">
            <button type="submit" class="btn">Save</button>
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

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    // Toggle Old Password
    $("#toggleOldPassword").on('click', function() {
        const passwordInput = $("#oldPassword");
        const icon = $(this);
        if (passwordInput.attr("type") === "password") {
            passwordInput.attr("type", "text");
            icon.removeClass("bi-eye-slash").addClass("bi-eye");
        } else {
            passwordInput.attr("type", "password");
            icon.removeClass("bi-eye").addClass("bi-eye-slash");
        }
    });

    // Toggle New Password
    $("#toggleNewPassword").on('click', function() {
        const passwordInput = $("#newPassword");
        const icon = $(this);
        if (passwordInput.attr("type") === "password") {
            passwordInput.attr("type", "text");
            icon.removeClass("bi-eye-slash").addClass("bi-eye");
        } else {
            passwordInput.attr("type", "password");
            icon.removeClass("bi-eye").addClass("bi-eye-slash");
        }
    });

    // Toggle Re-enter Password
    $("#toggleReenterPassword").on('click', function() {
        const passwordInput = $("#reenterPassword");
        const icon = $(this);
        if (passwordInput.attr("type") === "password") {
            passwordInput.attr("type", "text");
            icon.removeClass("bi-eye-slash").addClass("bi-eye");
        } else {
            passwordInput.attr("type", "password");
            icon.removeClass("bi-eye").addClass("bi-eye-slash");
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const token = localStorage.getItem('token'); 

    if (!token) {
        alert("Anda belum login! Silahkan login terlebih dahulu.");
        window.location.href = '/login';
        return;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const oldPassword = document.getElementById('oldPassword').value;
        const newPassword = document.getElementById('newPassword').value;
        const reenterPassword = document.getElementById('reenterPassword').value;

        if (newPassword !== reenterPassword) {
            Toastify({
                text: "🚫 Password baru dan konfirmasi password tidak cocok!",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: { background: "#FF4B2B" },
            }).showToast();
            return;
        }

        fetch('/api/user/password', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token,
            },
            body: JSON.stringify({
                old_password: oldPassword,
                password: newPassword,
                password_confirmation: reenterPassword,
            }),
        })
        .then(response => response.json())
        .then(data => {
            console.log("API Response:", data);
            if (data.message) {
                Toastify({
                    text: "✅ Password Berhasil Diubah! Anda akan diarahkan ke halaman login.",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: { background: "#4CAF50" },
                }).showToast();

                localStorage.removeItem('token');
                setTimeout(() => {
                    window.location.href = "{{ route('login.page') }}";
                }, 3000);
            } else {
                Toastify({
                    text: `🚫 ${data.errors?.old_password || "Gagal Memperbaharui Password!"}`,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style: { background: "#FF4B2B" },
                }).showToast();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Toastify({
                text: "❌ Terjadi Kesalahan Saat Memperbaharui Password!",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: { background: "#FF4B2B" },
            }).showToast();
        });
    });
});
</script>
@endsection
