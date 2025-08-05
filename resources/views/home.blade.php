<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        /* navbar */
        .navbar{
            background-color: #8576FF;
        }

        .nav-link{
            color: white;
            margin-bottom: 5px;
            text-align: end;
        }

        .nav-link-active{
            text-decoration: underline 0.1rem;
            text-underline-offset: 0.5em;
        }

        .profile{
            width: 35px;
            height: 35px;
            border-radius: 50%; 
            cursor: pointer;
            margin-left: 8px;
        }

        .image{
            width: 100%;
        }

        .container{
            margin-top: 80px;
            align-items: center;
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

        .card-text {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .card-title {
            margin-bottom: 15px;
        }

        .card-img-top {
            width: 100%;
            height: 250px; 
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

        /* Show Profile */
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
            color: #6b60c4;
            margin: 12px 0;
        }

        .sub-menu-link p {
            width: 100%;
        }

        .sub-menu-link i {
            width: 40px;
            border-radius: 50%;
            padding: 8px;
            margin-right: 5px;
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
        .sub-menu-link:hover i {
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

    <img class="image" src="{{asset('image/gambar1.png')}}" alt="gambar1">

    <div class="container">
        <h4>Live Auction</h4>
        <div class="row" id="live-auction-container" style="justify-content: center;">
            <!-- Live Auctions akan dirender di sini oleh JavaScript -->
        </div>
        <a href="{{ route('browseProduct') }}" class="btn btn-primary mt-3" style="width: 20%;">View All</a>
    </div>

    <div class="container">
        <h4>Upcoming Auction</h4>
        <div class="row" id="upcoming-auction-container" style="justify-content: center;">
            <!-- Upcoming Auctions akan dirender di sini oleh JavaScript -->
        </div>
    </div>


    <footer class="text-center text-lg-start text-white" style="background-image: linear-gradient(#55acee, #8576FF);">
      <div class="container p-4 pb-0">
        <section class="">
          <div class="row">
            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
              <h4 class="text-uppercase mb-4 font-weight-bold">
                Bid Plaza
              </h4>
              <p>
                Your Ultimate Destination for Exclusive Electronic Auctions – Where Smart Bidding Meets Unbeatable Deals!
              </p>
            </div>

            <hr class="w-100 clearfix d-md-none" />
  
            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                <h6 class="text-uppercase mb-4 font-weight-bold">Navigatios</h6>
                <p>
                  <a class="text-white" href="{{ route('home') }}">Home</a>
                </p>
                <p>
                  <a class="text-white" href="{{ route('jual_barang') }}">Sell Products</a>
                </p>
              </div>

            <hr class="w-100 clearfix d-md-none" />
  
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
              <h6 class="text-uppercase mb-4 font-weight-bold">Contact</h6>
              <p><i class="bi bi-geo-alt-fill"></i> Jl. jalan apa aja No.04, RT.01/RW.01, Kab. bebas, DI Yogyakarta, ID 33212</p>
              <p><i class="fbi bi-envelope-at-fill mr-3"></i> BidPlaza@gmail.com</p>
              <p><i class="bi bi-telephone-fill mr-3"></i> +62 987 654 321</p>
            </div>
  
            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
              <h6 class="text-uppercase mb-4 font-weight-bold">Follow us</h6>
  
              <!-- Facebook -->
              <a
                 class="btn btn-primary btn-floating m-1"
                 style="background-color: #3b5998;"
                 href="#!"
                 role="button"
                 ><i class="bi bi-facebook"></i
                ></a>
  
              <!-- Twitter -->
              <a
                 class="btn btn-primary btn-floating m-1"
                 style="background-color: #55acee"
                 href="#!"
                 role="button"
                 ><i class="bi bi-twitter"></i
                ></a>
  
              <!-- Instagram -->
              <a
                 class="btn btn-primary btn-floating m-1"
                 style="background-color: #ac2bac"
                 href="#!"
                 role="button"
                 ><i class="bi bi-instagram"></i
                ></a>
            </div>
          </div>
        </section>
      </div>

      <div class="text-center p-3" style="background-color: #8576FF">
        <strong>Copyright &copy; {{ date('Y') }} <a href="#">Bid Plaza</a>.</strong> All rights reserved.
      </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Target container untuk Live Auction dan Upcoming Auction
            const liveAuctionContainer = document.getElementById('live-auction-container');
            const upcomingAuctionContainer = document.getElementById('upcoming-auction-container');

            // Ambil token dari localStorage
            const token = localStorage.getItem("token");
            if (token) {
                console.log("Token yang ada di localStorage:", token);
            } else {
                console.log("Token tidak ditemukan di localStorage.");
            }

            // Ambil data dari API
            fetch("{{ url('/api/lelang') }}", {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "Authorization": "Bearer " + token // Tambahkan token ke header
                }
            })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Network response was not ok ' + response.statusText);
                }
                return response.json();
            })
            .then((response) => {
                console.log('Response Data:', response);
                const liveAuctions = Array.isArray(response.live_auctions) ? response.live_auctions : Object.values(response.live_auctions);
                const upcomingAuctions = Array.isArray(response.upcoming_auctions) ? response.upcoming_auctions : Object.values(response.upcoming_auctions);

                // Render Live Auctions
                liveAuctions.forEach((item, index) => {
                    const card = createAuctionCard(item, 'live', index);
                    liveAuctionContainer.appendChild(card);
                });

                // Render Upcoming Auctions
                upcomingAuctions.forEach((item, index) => {
                    const card = createAuctionCard(item, 'upcoming', index);
                    upcomingAuctionContainer.appendChild(card);
                });
            })
            .catch(error => {
                console.error('Error fetching auction data:', error);
                alert("Gagal memuat data lelang, silakan coba lagi.");
            });

            // Fungsi untuk membuat card auction
            function createAuctionCard(item, type, index) {
                console.log('Creating Auction Card for:', item); 
                const card = document.createElement('div');
                card.className = 'card col-4';
                card.style = 'padding: 0; width: 15rem; margin: 15px;';

                // Hitung waktu yang tersisa atau waktu mulai
                const countdownId = `countdown-${type}-${index}`;
                let timeRemaining = '';
                if (type === 'live') {
                    const endTime = new Date(item.time_remaining);
                    const now = new Date();
                    const diffTime = endTime - now;

                    if (diffTime <= 0) {
                        timeRemaining = 'Auction Ended';
                    } else {
                        const days = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((diffTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((diffTime % (1000 * 60)) / 1000);
                        timeRemaining = `${days}d ${hours}h ${minutes}m ${seconds}s`;
                    }
                } else {
                    const startTime = new Date(item.start_in);
                    const now = new Date();
                    const diffTime = startTime - now;

                    if (diffTime <= 0) {
                        timeRemaining = 'Auction Started';
                    } else {
                        const days = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((diffTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));
                        timeRemaining = `${days}d ${hours}h ${minutes}m`;
                    }
                }

                // Membuat URL dinamis berdasarkan nama_barang
                const auctionDetailRoute = `/detail_barang/${encodeURIComponent(item.nama_barang)}`;
                
                card.innerHTML = `
                    <img src="/uploads/${item.foto}" alt="Gambar Lelang" class="card-img-top" style="object-fit: cover;">
                    <div class="card-body" style="justify-content: space-between;">
                        <h5 class="card-title text-center">${item.nama_barang}</h5>
                        <div style="display: flex; justify-content: space-between;">
                            <p class="card-text">Current bid:</p>
                            <p><strong>Rp ${new Intl.NumberFormat('id-ID').format(item.current_bid)}</strong></p>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <p>${type === 'live' ? 'End in:' : 'Start in:'}</p>
                            <div class="d-flex">
                                <i class="bi bi-clock-history" style="margin-right: 5px;"></i>
                                <p id="${countdownId}">${timeRemaining}</p>
                            </div>
                        </div>
                        <a href="${auctionDetailRoute}" class="btn btn-primary">${type === 'live' ? 'Place a bid' : 'View Detail'}</a>
                    </div>
                `;
                return card;
            }
        });
    </script>

    <script>
        let subMenu =document.getElementById("subMenu");
    
        function toggleMenu() {
            subMenu.classList.toggle("open-menu");
        }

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
            if (data.pengguna && data.pengguna.username) {
                document.getElementById('username-display').textContent = data.pengguna.username;
            } else {
                alert('Gagal mendapatkan data pengguna.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memuat data pengguna.');
        });
    });
    </script>
</body>
</html>