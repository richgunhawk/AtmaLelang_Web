        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta http-equiv="X-UA-Compatible" content="ie=edge">
            <title>Jual Barang</title>

            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
            <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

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
                    text-align: end;
                    margin-bottom: 5px;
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

                .container{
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
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" aria-current="page" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-active" aria-current="page" href="{{ route('jual_barang') }}"><strong>Sell Product</strong></a>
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
                                <h3 id="username-jual"></h3>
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

                <div class="container mb-5">
                    <div class="gradient-background">
                    <h2 class="text-center mb-4 text-3xl font-bold text-white">Jual Barang</h2>
                    <form id="sellItemForm" enctype="multipart/form-data">
                        @csrf
                        <!-- Input fields -->
                        <div class="mb-3">
                            <label for="nama" class="block text-white font-bold mb-2">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama_barang" placeholder="Nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="harga" class="block text-white font-bold mb-2">Harga Awal</label>
                            <input type="number" class="form-control" id="harga" name="harga_barang" placeholder="Harga Awal" required>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="block text-white font-bold mb-2">Foto</label>
                            <input type="file" class="form-control" id="foto" name="gambar_barang" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="block text-white font-bold mb-2">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi_barang" rows="3" placeholder="Deskripsi"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="kondisi" class="block text-white font-bold mb-2">Kondisi</label>
                            <select class="form-control" id="kondisi" name="kondisi_barang" required>
                                <option value="Sangat Baik">Sangat Baik</option>
                                <option value="Baik">Baik</option>
                                <option value="Normal">Normal</option>
                                <option value="Lecet Pemakaian">Lecet Pemakaian</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <div class="flex justify-center">
                            <button type="submit" class="btn btn-primary w-50">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>

            <footer class="text-center text-lg-start text-white" style="background-image: linear-gradient(#55acee, #8576FF);">
                <div class="containerB p-4 pb-0">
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
            
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                let subMenu =document.getElementById("subMenu");
            
                function toggleMenu() {
                    subMenu.classList.toggle("open-menu");
                }

                const token = localStorage.getItem('token');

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
                        document.getElementById('username-jual').textContent = data.pengguna.username;
                    } else {
                        alert('Gagal mendapatkan data pengguna.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memuat data pengguna.');
                });
            </script>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('sellItemForm');

                // Mengecek token sebelum melanjutkan
                const token = localStorage.getItem('token');
                if (!token) {
                    Toastify({
                        text: "❌ Anda Belum Login! Silahkan Login Terlebih Dahulu!",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "#FF4B2B",
                            color: "#fff",
                        },
                    }).showToast();

                    setTimeout(() => {
                        window.location.href = '/loginAPI'; // Redirect ke halaman login
                    }, 3000);
                    return;
                }

                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const formData = new FormData(form);

                    fetch('/api/barang', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token,
                        },
                        body: formData,
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Terjadi kesalahan pada server: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.message) {
                            Toastify({
                                text: "✅ Barang Berhasil Dikirim ke Admin!",
                                duration: 3000,
                                gravity: "top",
                                position: "right", // Toast di kanan atas
                                style: {
                                    background: "#4CAF50", // Hijau
                                    color: "#fff",
                                },
                            }).showToast();
                            form.reset();
                        } else {
                            Toastify({
                                text: `🚫 Error: ${data.error || 'Gagal Menambahkan Barang!'}`,
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: {
                                    background: "#FF4B2B",
                                    color: "#fff",
                                },
                            }).showToast();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Toastify({
                            text: "❌ Terjadi Kesalahan Saat Mengirimkan Data!",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: {
                                background: "#FF4B2B",
                                color: "#fff",
                            },
                        }).showToast();
                    });
                });
            });
        </script>
    </body>
</html>