<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .gradient-background {
            background: linear-gradient(135deg, #6a5acd, #87cefa);
            border-radius: 15px;
            padding: 30px;
        }
        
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

        .containerB{
            margin-top: 80px;
            max-width: 750px;
        }

        .btn {
            width: 100%;
            border: none;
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
                        <a class="nav-link" aria-current="page" href="{{ route('home') }}">Home</a>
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
                <img src="{{ asset('image/standar.png') }}" 
                    alt="profile" class="profile float-end" onclick="toggleMenu()">
            </div>
            
            {{-- Untuk show profile --}}
            <div class="sub-menu-wrap" id="subMenu">
                <div class="sub-menu">
                    <div class="user-info d-flex">
                        <img src="{{ asset('image/standar.png') }}" alt="profile picture">
                        <h3>Name</h3>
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

    <div class="containerB mx-auto mt-10 max-w-2xl text-center mb-5">
    <div class="bg-gradient-to-r from-green-400 to-purple-500 p-8 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold text-white mb-6">Pembayaran Anda Sukses !</h1>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <img src="https://ventionstore.id/wp-content/uploads/2024/06/%E2%95%93%E2%89%88%E2%95%90%E2%95%9D-.jpg" alt="Power Bank Mode GOD" class="w-40 h-40 mx-auto rounded-full mb-4">
            <p class="text-lg font-semibold">Nama Barang</p>
            <p class="text-xl font-bold mb-4">Total harga : Rp 380.000</p>
            <button onclick="window.location.href='/home'" class="bg-white border border-gray-300 text-gray-800 py-2 px-8 rounded-full mt-4 shadow-md hover:bg-gray-100 transition-colors">Kembali ke Beranda</button>
            <hr class="my-6 border-t-2 border-gray-300">
            <p class="text-gray-800">Pembayaran Berhasil Sejak :<br> <span class="font-semibold">{{ $waktuPembayaran }}</span></p>
        </div>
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
    let subMenu =document.getElementById("subMenu");

    function toggleMenu() {
        subMenu.classList.toggle("open-menu");
    }
</script>  
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>