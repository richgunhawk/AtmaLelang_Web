<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .sub-menu {
            background: #fff;
            padding: 20px;
            margin: 10px;
        }

        .sub-menu-wrap {
            position: absolute;
            top: 100%;
            right: 10%;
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

        .sub-menu-link img {
            width: 40px;
            background: #e5e5e5;
            border-radius: 50%;
            padding: 8px;
            margin-right: 15px;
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
    <div class="sub-menu-wrap" id="subMenu">
        <div class="sub-menu">
            <div class="user-info">
                <img src="image/user.png" alt="profile picture">
                <h3>Name</h3>
            </div>
            <hr>
    
            <div href="#" class="sub-menu-link">
                <image src="public/images/profile.png">
                <p>Edit Profile</p>
                <span></span>
            </div>
            <div href="#" class="sub-menu-link">
                <image src="public/images/profile.png">
                <p>Change Password</p>
                <span></span>
            </div>
            <div href="#" class="sub-menu-link">
                <image src="public/images/profile.png">
                <p>Logout</p>
                <span></span>
            </div>
        </div>
    </div>
    
    <script>
        let subMenu =document.getElementById("subMenu");
    
        function toggleMenu() {
            subMenu.classList.toggle("open-menu");
        }
    </script>
</body>
</html>