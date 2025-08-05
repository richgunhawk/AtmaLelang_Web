<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .navbar {
            background-color: #8576FF;
        }

        .nav-link {
            color: white;
            margin-bottom: 5px;
            text-align: end;
        }

        .nav-link-active {
            text-decoration: underline 0.1rem;
            text-underline-offset: 0.5em;
        }

        .profile {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            margin-left: 8px;
        }

        .container {
            margin-top: 80px;
            text-align: center;
        }

        .card {
            background-color: #F3F1FF;
            border: none;
            text-align: left;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card-title {
            margin-bottom: 15px;
        }

        .btn {
            background-color: #8576FF;
            color: white;
            border: none;
        }

        .btn:hover {
            background-color: #5a45ff;
            color: white;
        }

        .sub-menu {
            background: #fff;
            padding: 20px;
            margin: 10px;
            border-radius: 15px;
        }

        .sub-menu-wrap {
            position: absolute;
            top: 100%;
            right: 2%;
            width: 320px;
            max-height: 0px;
            overflow: hidden;
            transition: max-height 0.5s;
            border-radius: 15px;
        }

        .sub-menu-wrap.open-menu {
            max-height: 400px;
        }

        .user-info {
            font-weight: 500;
            color: #6b60c4;
        }

        .user-info img {
            width: 60px;
            border-radius: 50%;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid mx-3">
            <a class="navbar-brand d-flex align-items-center" href="#" style="color: white;">
                <img src="{{ asset('image/logo.png') }}" alt="Logo Bid Plaza" style="width: 40px; height: 40px; margin-right: 10px;">
                Bid Plaza
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link nav-link-active" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('jual_barang') }}">Sell Product</a>
                    </li>
                </ul>
                <img src="{{ asset('image/user.jpg') }}" alt="profile" class="profile float-end" onclick="toggleMenu()">
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="text-3xl font-bold mb-6">Pembayaran</h1>
        <div class="card mb-4 p-4">
            <div id="user-address" class="mb-3">
                <h5 class="font-bold">Alamat</h5>
                <p id="user-address-text">Loading address...</p>
            </div>

            <div id="product-details">
                <h5 class="font-bold mb-3">Barang</h5>
                <div class="d-flex">
                    <img id="product-image" alt="Nama Barang" class="w-25 rounded-lg me-3">
                    <div>
                        <p id="product-name" class="fw-bold">Loading...</p>
                        <p id="product-price">Loading...</p>
                    </div>
                </div>
                <hr class="my-3">
                <p id="total-price" class="fw-bold">Total harga: Loading...</p>
            </div>
        </div>

        <div class="card p-4">
            <h5 class="font-bold">Metode Pembayaran</h5>
            <select class="form-select mt-3">
                <option>Transfer Bank</option>
                <option>Dana</option>
                <option>GoPay</option>
            </select>
        </div>

        <form action="{{ route('payment.success') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn w-100">Bayar</button>
        </form>
    </div>

    <footer class="text-center text-white mt-5" style="background-color: #8576FF;">
        <p>&copy; {{ date('Y') }} Bid Plaza. All rights reserved.</p>
    </footer>

    <script>
        // Toggle menu visibility
        function toggleMenu() {
            const subMenu = document.getElementById("subMenu");
            subMenu.classList.toggle("open-menu");
        }

        // Fetch user and product details
        document.addEventListener('DOMContentLoaded', function () {
            const token = localStorage.getItem('token');
            if (!token) {
                alert('Anda belum login. Silakan login terlebih dahulu.');
                window.location.href = '/loginAPI';
                return;
            }

            fetch('/api/user/profile', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('user-address-text').textContent = data.pengguna.alamat || 'Alamat tidak tersedia';
            });

            fetch('/api/lelang', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            })
            .then(response => response.json())
            .then(data => {
                const product = data.live_auctions[0];
                document.getElementById('product-image').src = /uploads/${product.foto};
                document.getElementById('product-name').textContent = product.nama_barang;
                document.getElementById('product-price').textContent = Rp ${new Intl.NumberFormat('id-ID').format(product.current_bid)};
                document.getElementById('total-price').textContent = Total harga: Rp ${new Intl.NumberFormat('id-ID').format(product.current_bid)};
            });
        });
    </script>
</body>
</html>