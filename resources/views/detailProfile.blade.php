<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- ICONS -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <title>Detail Profile</title>
    <style>
      @import url(https://fonts.googleapis.com/css?family=Inter:100,200,300,regular,500,600,700,800,900);
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
      }
      body {
        background-color: #dbe2f4;
      }
      .container {
        display: flex;
        align-items: flex-start;
        width: 100%;
        min-height: 100vh;
      }
      .content {
        flex: 1;
        margin-left: 30px;
      }
      .sidebar {
        position: relative;
        width: 250px;
        height: 100vh;
        display: flex;
        flex-direction: column;
        gap: 20px;
        background-color: #fff;
        padding: 24px;
        border-top-right-radius: 30px;
        border-bottom-right-radius: 30px;
        transition: all 0.3s;
      }
      .sidebar .head {
        display: flex;
        gap: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f6f6f6;
      }
      .user-img {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        overflow: hidden;
      }
      .user-img img {
        width: 100%;
        object-fit: cover;
      }
      .user-details .title,
      .menu .title {
        font-size: 10px;
        font-weight: 500;
        color: #757575;
        text-transform: uppercase;
        margin-bottom: 10px;
      }
      .user-details .name {
        font-size: 14px;
        font-weight: 500;
      }
      .nav {
        flex: 1;
      }
      .menu ul li {
        position: relative;
        list-style: none;
        margin-bottom: 5px;
      }
      .menu ul li a {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #757575;
        text-decoration: none;
        padding: 12px 8px;
        border-radius: 8px;
        transition: all 0.3s;
      }
      .menu ul li a:hover,
      .menu ul li.active > a {
        background: linear-gradient(90deg, #8576FF, #7BC9FF); /* Gradasi saat hover dan aktif */
        color: #fff; /* Mengubah warna teks saat aktif */
      }
      .menu ul li .icon {
        font-size: 20px;
      }
      .menu ul li .text {
        flex: 1;
      }
      .menu ul li .arrow {
        font-size: 14px;
        transition: all 0.3s;
      }
      .menu ul li.active .arrow {
        transform: rotate(180deg);
      }
      .menu .sub-menu {
        display: none;
        margin-left: 20px;
        padding-left: 20px;
        padding-top: 5px;
        border-left: 1px solid #f6f6f6;
      }
      .menu .sub-menu li a {
        padding: 10px 8px;
        font-size: 12px;
      }
      .menu:not(:last-child) {
        padding-bottom: 10px;
        margin-bottom: 20px;
        border-bottom: 2px solid #f6f6f6;
      }
      .menu-btn {
        position: absolute;
        right: -14px;
        top: 3.5%;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items : center;
        justify-content: center;
        cursor: pointer;
        color: #757575;
        border: 2px solid #f6f6f6;
        background-color: #fff;
      }
      .menu-btn:hover i {
        color: #000;
      }
      .menu-btn i {
        transition: all 0.3s;
      }
      .sidebar.active {
        width: 92px;
      }
      .sidebar.active .menu-btn i {
        transform: rotate(180deg);
      }
      .sidebar.active .user-details {
        display: none;
      }
      .sidebar.active .menu .title {
        text-align: center;
      }
      .sidebar.active .menu ul li .arrow {
        display: none;
      }
      .sidebar.active .menu > ul > li > a {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .sidebar.active .menu > ul > li > a .text {
        position: absolute;
        left: 70px;
        top: 50%;
        transform: translateY(-50%);
        padding: 10px;
        border-radius: 4px;
        color: #fff;
        background-color: #000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s;
      }
      .sidebar.active .menu > ul > li > a .text::after {
        content: "";
        position: absolute;
        left: -5px;
        top: 20%;
        width: 20px;
        height: 20px;
        border-radius: 2px;
        background-color: #000;
        transform: rotate(45deg);
        z-index: -1;
      }
      .sidebar.active .menu > ul > li > a:hover .text {
        left: 50px;
        opacity: 1;
        visibility: visible;
      }
      .sidebar.active .menu .sub-menu {
        position: absolute;
        top: 0;
        left: 20px;
        width: 200px;
        border-radius: 20px;
        padding: 10px 20px;
        border: 1px solid #f6f6f6;
        background-color: #fff;
        box-shadow: 0px 10px 8px rgba(0, 0, 0, 0.1);
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="sidebar">
        <div class="menu-btn">
          <i class="ph-bold ph-caret-left"></i>
        </div>
        <div class="head">
          <div class="user-img">
            <img src="{{ asset('image/standar.jpg') }}" alt="User  Image" />
          </div>
          <div class="user-details">
            <p class="title">web developer</p>
            <p class="name" id="username-display-web"></p>
          </div>
        </div>
        <div class="nav">
          <div class="menu">
            <p class="title">Main</p>
            <ul>
                <li>
                    <a href="{{ route('editProfile') }}">
                        <i class="icon ph-bold ph-user"></i>
                        <span class="text">Edit Profile</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('changePassword') }}">
                        <i class="icon ph-bold ph-lock"></i>
                        <span class="text">Change Password</span>
                    </a>
                </li>
            </ul>
          </div>
          <div class="menu">
            <p class="title">Settings</p>
            <ul>
                <li>
                    <a href="{{ route('settings') }}">
                        <i class="icon ph-bold ph-gear"></i>
                        <span class="text">Settings</span>
                    </a>
                </li>
            </ul>
          </div>
        </div>
        <div class="menu">
          <p class="title">Account</p>
          <ul>
            <li>
              <a href="{{ route('home') }}">
                <i class="icon ph-bold ph-house"></i>
                <span class="text">Home</span>
              </a>
            </li>
            <li>
              <a href="{{ route('loginRegister') }}">
                <i class="icon ph-bold ph-sign-out"></i>
                <span class="text">Logout</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <!-- Content -->
      <div class="content">
          @yield('content')
      </div>
    </div>

    <!-- Jquery -->
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
      integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
      crossorigin="anonymous"
    ></script>
    <script src="script.js"></script>
    <script>
        $(".menu > ul > li").click(function (e) {
        // remove active from already active
        $(this).siblings().removeClass("active");
        // add active to clicked
        $(this).toggleClass("active");
        // if has sub menu open it
        $(this).find("ul").slideToggle();
        // close other sub menu if any open
        $(this).siblings().find("ul").slideUp();
        // remove active class of sub menu items
        $(this).siblings().find("ul").find("li").removeClass("active");
        });

        $(".menu-btn").click(function () {
        $(".sidebar").toggleClass("active");
        });
    </script>
    <script>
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
                document.getElementById('username-display-web').textContent = data.pengguna.username;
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