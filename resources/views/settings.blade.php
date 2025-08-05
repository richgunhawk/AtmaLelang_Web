@extends('detailProfile')

@section('title', 'Settings')

@section('content')
<head>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>

<div class="container">
    <div class="delete">
        <h3><strong>Settings</strong></h3>
        <br>
        <h5><strong>Delete Account</strong></h5>
        <p>Once you delete this account, there is no going back. Please be certain.</p>
        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteAccountModal">
            Delete Account
        </button>
    </div>

    <!-- Modal Konfirmasi -->
    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteAccountModalLabel">Confirm Deletion</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete your account? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" id="confirm-delete-btn" class="btn btn-danger">Delete Account</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400&display=swap');

    body {
        background-color: #f0f0f0;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }

    h3 {
        color: #8576FF;
    }

    .delete {
        margin-top: 20px;
    }

    .container {
        margin: 0;
        padding: 0;
    }

    @media (max-width: 576px) {
        .delete p {
            font-size: 14px;
        }

        .btn {
            width: 90%;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    const token = localStorage.getItem('token');

    confirmDeleteBtn.addEventListener('click', function () {
        if (!token) {
            Toastify({
                text: "🚫 Token not found. Please login again.",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: { background: "#FF4B2B" }
            }).showToast();
            return;
        }

        fetch('/api/user/delete-account', {
            method: 'DELETE',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Failed to delete account.');
            return response.json();
        })
        .then(data => {
            Toastify({
                text: "✅ " + data.message,
                duration: 3000,
                gravity: "top",
                position: "right",
                style: { background: "#4CAF50" }
            }).showToast();

            // Hapus token dari localStorage
            localStorage.removeItem('token');

            // Redirect ke halaman login
            setTimeout(() => window.location.href = "{{ route('login.page') }}", 3000);
        })
        .catch(error => {
            console.error('Error:', error);
            Toastify({
                text: "🚫 " + error.message,
                duration: 3000,
                gravity: "top",
                position: "right",
                style: { background: "#FF4B2B" }
            }).showToast();
        });
    });
});

</script>


@endsection
