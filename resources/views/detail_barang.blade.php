<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .navbar{
            background-color: #8576FF;
        }

        .nav-link{
            color: white;
            text-align: end;
            margin-bottom: 5px;
        }

        .nav-link-active{
            text-decoration: underline 0.1rem;
            text-underline-offset: 0.5em;
        }

        .container{
            margin-top: 80px;
            display: flex;
        }

        .images {
            width: 100%;
            margin: 10px;
        }
        
        .card{
            width: 100%;
        }

        .card-img-top {
            width: 100%;
            height: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 5px;
        }

        .bid {
            justify-content: space-between;
            display: flex;
            width: 80%;
        }

        .btn {
            background-color: #8576FF;
            color: white;
            width: 100%;
            border: none;
        }
        
        .btn:hover {
            background-color: #5a45ff;
            color: white;
        }

        .profile{
            width: 35px;
            height: 35px;
            border-radius: 50%; 
            cursor: pointer;
            margin-left: 8px;
        }
        /* Show Profile */
        .sub-menu {
                background: #fff;
                padding: 20px;
                margin: 10px;
            }

            .sub-menu-wrap {
                position: absolute;
                top: 100%;
                right: 2%;
                width: 320px;
                max-height: 0px;
                overflow: hidden;
                transition: max-height 0.5s;
            }

            .sub-menu-wrap.open-menu {
                max-height: 400px;
            }

            .user-info {
                font-weight: 500;
            }


            .user-info img {
                width: 60px;
                border-radius: 50%;
                margin-right: 15px;
            }

            .sub-menu hr {
                border: 0;
                height: 1px;
                width: 100%;
                background: #ccc;
                margin:  15px 0 10px;
            }

            .sub-menu-link {
                display: flex;
                align-items: center;
                text-decoration: none;
                color: #525252;
                margin: 12px 0;
            }

            .sub-menu-link p {
                width: 100%;
            }

            .sub-menu-link i {
                width: 40px;
                border-radius: 50%;
                padding: 8px;
                margin-right: 10px;
            }

            .sub-menu-link span {
                font-size: 22px;
                transition: transform 0.5s;
            }

            .sub-menu-link:hover span {
                font-size: 22px;
                transform: translateX(5px);
            }

            .sub-menu-link:hover p {
                font-weight: 600;
                transform: translateX(5px);
            }
        </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid mx-3">
        <a class="navbar-brand d-flex align-items-center" href="#" style="color: white;">
            <img src="{{ asset('image/logo1.png') }}" alt="Logo Bid Plaza" style="width: 40px; height: 40px; margin-right: 10px;">
            Bid Plaza
        </a>
            <button class="navbar-toggler justify" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link nav-link-active" aria-current="page" href="{{ route('home') }}"><Strong>Home</Strong></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('jual_barang') }}">Sell Product</a>
                    </li>
                </ul>
            </div>
            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <form class="d-flex" role="search">
                    <input class="form-control " type="search" placeholder="Search" aria-label="Search">
                </form>
                <img src="{{ asset('image/standar.jpg') }}" 
                    alt="profile" class="profile float-end" onclick="toggleMenu()">
            </div>
            {{-- Untuk show profile --}}
            <div class="sub-menu-wrap" id="subMenu">
                <div class="sub-menu">
                    <div class="user-info d-flex">
                        <img src="{{ asset('image/standar.jpg') }}" alt="profile picture">
                        <h3 id="username-display"></h3>
                    </div>
                    <hr>
                    <a href="{{ route('editProfile') }}" class="sub-menu-link d-flex justify-items-center">
                        <i class="bi bi-person-circle"></i>
                        <p class="mb-0">Edit Profile</p>
                        <span></span>
                    </a>
                    <a href="{{ route('loginRegister') }}" class="sub-menu-link d-flex justify-items-center">
                        <i class="bi bi-box-arrow-right"></i>
                        <p class="mb-0">Logout</p>
                        <span></span>
                    </a>                    
                </div>
            </div>
        </div>
    </nav>

    <div class="container d-flex">
        <div class="card mb-3" id="auction-card">
            <div class="row g-0">
                <div class="col-md-6">
                    <img id="auction-image" class="card-img-top" style="object-fit: cover;" />
                </div>
                <div class="col-md-6">
                    <div class="card-body" style="margin: 15px;">
                        <h2 id="item-name"> </h2>
                        <h5 id="start-price">Rp </h5>
                        <p id="item-description"> </p>
                        <h6 id="item-condition"> </h6>
                        <h6 id="auction-schedule"> </h6>

                        <div class="d-flex">
                            <h6>Time Remaining : </h6>
                            <strong><p class="card-text ml-3" id="countdown"></p></strong>
                        </div>

                        <div class="bid mt-4">
                            <h6>
                                Current bid : 
                                <br>
                                <span id="currentBid"></span>
                            </h6>
                            <h6>
                                Pemenang lelang: 
                                <br>
                                <p id="winner" style="display: none;"><span id="winnerName"></span></p>
                            </h6>
                        </div>

                        <form class="d-flex mt-3" id="bidForm">
                            <input class="form-control me-2" type="number" id="bidAmount" name="bid_amount" min="0" required>
                            <button class="btn" type="submit" style="width: 50%">Place Bid</button>
                        </form>

                        <a href="{{ route('payment', ['id' => 'placeholder']) }}" class="btn btn-primary mt-3" style="width: 100%;">Payment</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
        
        const token = localStorage.getItem('token');
        const idLelang = localStorage.getItem("selectedAuctionId"); // Ambil id_lelang dari localStorage

        if (!idLelang) {
            alert("ID lelang tidak ditemukan. Kembali ke halaman utama.");
            window.location.href = '/'; // Redirect jika tidak ada ID
            return;
        }

        // Panggil fungsi untuk mengambil detail barang
        fetchAuctionDetails(idLelang);

        // Fetch detail barang berdasarkan id_lelang
        function fetchAuctionDetails(idLelang) {
            fetch(/api/lelang/${idLelang}, {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": "Bearer " + token
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error("Gagal mengambil data lelang.");
                }
                return response.json();
            })
            .then(data => {
                if (data) {
                    populateView(data);
                    startTimeRemaining(data);
                } else {
                    alert("Data lelang tidak ditemukan.");
                }
            })
            .catch(error => {
                console.error("Error fetching auction details:", error);
            });
        }

        // Populate view dengan data barang
        function populateView(item) {
            // Pastikan nama barang, harga barang, dan atribut lainnya sesuai dengan struktur JSON yang diterima
            document.querySelector("#item-name").textContent = item.barang.nama_barang;
            document.querySelector("#start-price").textContent = "Harga Awal: Rp " + parseFloat(item.barang.harga_barang).toLocaleString('id-ID'); // Menggunakan harga_barang
            document.querySelector("#item-description").textContent = item.barang.deskripsi_barang; // Menggunakan deskripsi_barang
            document.querySelector("#item-condition").textContent = "Kondisi: " + item.barang.kondisi_barang; // Menggunakan kondisi_barang
            document.querySelector("#auction-schedule").textContent = "Jadwal Lelang: " + item.tanggal_bid;
            document.querySelector("#currentBid").textContent = "Rp " + parseFloat(item.current_bid).toLocaleString('id-ID'); // Menggunakan current_bid
            document.querySelector("#auction-image").src = /uploads/${item.barang.gambar_barang}; // Menggunakan gambar_barang
        }

        // Hitung "time remaining"
        function startTimeRemaining(item) {
            const countdownElement = document.querySelector("#countdown");
            const endBidDate = new Date(item.barang.waktu_selesai); // Menggunakan waktu_selesai
            const now = new Date();
            const remainingTime = endBidDate - now;

            if (remainingTime <= 0) {
                countdownElement.textContent = "Lelang selesai!";
            } else {
                const hours = Math.floor(remainingTime / (1000 * 60 * 60));
                const minutes = Math.floor((remainingTime % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((remainingTime % (1000 * 60)) / 1000);
                countdownElement.textContent = ${hours}h ${minutes}m ${seconds}s;
            }
        }
    });
    console.log("ID Lelang: ", idLelang); // Pastikan idLelang ada
    console.log("Token: ", token); 
    </script>
</body>
</html>