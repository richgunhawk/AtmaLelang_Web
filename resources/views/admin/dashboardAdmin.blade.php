<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Document</title>
    <script src="https://kit.fontawesome.com/6cc4d9eec0.js" crossorigin="anonymous"></script>

    <style>
        .wrapper {
            display: flex;
            width: 100%;
       
        }
        #sidebar {
            width: 10rem;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 999;
            background: #7386D5;
            color: #fff;
            transition: all 0.3s;
        }
        a[data-toggle="collapse"] {
            position: relative;
        }

        .dropdown-toggle::after {
            display: block;
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
        }
        a, a:hover, a:focus {
            color: inherit;
            text-decoration: none;
            transition: all 0.3s;
        }

        #sidebar {
            background: #7386D5;
            color: #fff;
            transition: all 0.3s;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #6d7fcc;
        }

        #sidebar ul.components {
            padding: 20px 0;
            border-bottom: 1px solid #47748b;
        }

        #sidebar ul p {
            color: #fff;
            padding: 10px;
        }

        #sidebar ul li a {
            padding: 10px;
            font-size: 1.1em;
            display: block;
        }
        #sidebar ul li a:hover {
            color: #7386D5;
            background: #fff;
        }

        #sidebar ul li.active > a, a[aria-expanded="true"] {
            color: #fff;
            background: #6d7fcc;
        }
        ul ul a {
            font-size: 0.9em !important;
            padding-left: 30px !important;
            background: #6d7fcc;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>Bid Plaza</h3>
            </div>
    
            <ul class="list-unstyled components">
                <li>
                    <a href="{{url('/admin/#')}}">Data Pengguna</a>
                </li>
                <li>
                    <a href="{{url('/admin/data_barang')}}">Data Barang</a>
                </li>
                <li>
                    <a href="{{url('/admin/data_lelang')}}">Data Lelang</a>
                </li>
            </ul>
    
        </nav>
        <!-- Navbar-->
        <nav class="navbar navbar-expand-lg" style="width: 100%; background: #7386d5">
            <div class="container-fluid" style="background: #7386d5">
                <button type="button" id="sidebarCollapse" class="btn" style="border: 1px solid white">
                    <i class="fas fa-align-left"></i>
                    <span style="color: white; ">Open Sidebar</span>
                </button>
                
                <button class="btn" style="color: white; border: 1px solid white" type="submit">
                    <a href="/">
                    Logout</a>
                </button>
                
                </div>
            </div>
        </nav>
    </div>
    <div style="margin-left:10rem; width: calc(100%-10rem); min-height: 100vh; padding:1rem; overflow-x: auto">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>