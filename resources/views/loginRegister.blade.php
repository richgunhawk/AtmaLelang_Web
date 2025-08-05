<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
        integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <title>Login - Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #444;
        }

        .container {
            position: relative;
            width: 100vw;
            height: 100vh;
            background: #fff;
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.3), 0 6px 20px 0 rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .container::before {
            content: "";
            position: absolute;
            top: 0;
            left: -50%;
            width: 100%;
            height: 100%;
            background: linear-gradient(-45deg, #8576FF, #7BC9FF);
            z-index: 6;
            transform: translateX(100%);
            transition: 1s ease-in-out;
        }

        .signin-signup {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 5;
        }

        form {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            width: 40%;
            min-width: 238px;
            padding: 0 10px;
        }

        form.sign-in-form {
            opacity: 1;
            transition: 0.5s ease-in-out;
            transition-delay: 1s;
        }

        form.sign-up-form {
            opacity: 0;
            transition: 0.5s ease-in-out;
            transition-delay: 1s;
        }

        .title {
            font-size: 35px;
            color: #8576FF;
            margin-bottom: 10px;
        }

        .input-field {
            width: 100%;
            height: 50px;
            background: #f0f0f0;
            margin: 10px 0;
            border: 2px solid #8576FF;
            border-radius: 50px;
            display: flex;
            align-items: center;
        }

        .input-field i {
            flex: 1;
            text-align: center;
            color: #666;
            font-size: 18px;
        }

        .input-field input {
            flex: 5;
            background: none;
            border: none;
            outline: none;
            width: 100%;
            font-size: 18px;
            font-weight: 600;
            color: #444;
        }

        .btn {
            width: 150px;
            height: 50px;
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

        a {
            text-decoration: none;
        }

        .panels-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-around;
            width: 35%;
            min-width: 238px;
            padding: 0 10px;
            text-align: center;
            z-index: 6;
        }

        .left-panel {
            pointer-events: none;
        }

        .content {
            color: #fff;
            transition: 1.1s ease-in-out;
            transition-delay: 0.5s;
        }

        .panel h3 {
            font-size: 24px;
            font-weight: 600;
        }

        .panel p {
            font-size: 15px;
            padding: 10px 0;
        }

        .image {
            width: 100%;
            transition: 1.1s ease-in-out;
            transition-delay: 0.4s;
        }

        .left-panel .image,
        .left-panel .content {
            transform: translateX(-200%);
        }

        .right-panel .image,
        .right-panel .content {
            transform: translateX(0);
        }

        .account-text {
            display: none;
        }

        /*Animation*/
        .container.sign-up-mode::before {
            transform: translateX(0);
        }

        .container.sign-up-mode .right-panel .image,
        .container.sign-up-mode .right-panel .content {
            transform: translateX(200%);
        }

        .container.sign-up-mode .left-panel .image,
        .container.sign-up-mode .left-panel .content {
            transform: translateX(0);
        }

        .container.sign-up-mode form.sign-in-form {
            opacity: 0;
        }

        .container.sign-up-mode form.sign-up-form {
            opacity: 1;
        }

        .container.sign-up-mode .right-panel {
            pointer-events: none;
        }

        .container.sign-up-mode .left-panel {
            pointer-events: all;
        }

        /*Responsive*/
        @media (max-width:779px) {
            .container {
                width: 100vw;
                height: 100vh;
            }
        }

        @media (max-width:635px) {
            .container::before {
                display: none;
            }

            form {
                width: 80%;
            }

            form.sign-up-form {
                display: none;
            }

            .container.sign-up-mode2 form.sign-up-form {
                display: flex;
                opacity: 1;
            }

            .container.sign-up-mode2 form.sign-in-form {
                display: none;
            }

            .panels-container {
                display: none;
            }

            .account-text {
                display: initial;
                margin-top: 30px;
            }
        }

        @media (max-width:320px) {
            form {
                width: 90%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="signin-signup">
            <!-- Sign-In Form -->
            <form id="loginForm">
                <img src="{{ asset('image/logo2.png') }}" alt="Logo" style="width: 80px; margin-bottom: 10px;">
                <h2 class="title">Sign in</h2>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" id="loginUsername" name="username" placeholder="Username" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="loginPassword" name="password" placeholder="Password" required>
                </div>
                <input type="button" id="loginButton" value="Login" class="btn">
                <p id="loginMessage" style="color: red; text-align: center;"></p>
            </form>

            <!-- Sign-Up Form -->
            <form id="registerForm">
                <img src="{{ asset('image/logo2.png') }}" alt="Logo" style="width: 80px; margin-bottom: 10px;">
                <h2 class="title">Sign up</h2>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" id="username" name="username" placeholder="Username" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-phone"></i>
                    <input type="text" id="phone" name="phone" placeholder="Phone Number" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" id="alamat" name="alamat" placeholder="Alamat" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="confirmation_password" name="password_confirmation"
                        placeholder="Confirm Password" required>
                </div>
                <input type="button" id="registerButton" value="Sign up" class="btn">
                <p id="registerMessage" style="color: red; text-align: center;"></p>
            </form>
        </div>
        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h3>Sudah punya akun?</h3>
                    <button class="btn" id="sign-in-btn">Sign in</button>
                </div>
                <img src="signin.svg" alt="" class="image">
            </div>
            <div class="panel right-panel">
                <div class="content">
                    <h3>Belum punya akun?</h3>
                    <button class="btn" id="sign-up-btn">Sign up</button>
                </div>
                <img src="signup.svg" alt="" class="image">
            </div>
        </div>
    </div>

    <script>
        // Switch to Sign-Up mode
        const sign_in_btn = document.querySelector("#sign-in-btn");
        const sign_up_btn = document.querySelector("#sign-up-btn");
        const container = document.querySelector(".container");

        sign_up_btn.addEventListener("click", () => {
            container.classList.add("sign-up-mode");
        });

        sign_in_btn.addEventListener("click", () => {
            container.classList.remove("sign-up-mode");
        });

        document.addEventListener('DOMContentLoaded', function() {
            const registerButton = document.getElementById('registerButton');

            // Fungsi Registrasi
            if (registerButton) {
                registerButton.addEventListener('click', function() {
                    const username = document.getElementById('username').value;
                    const email = document.getElementById('email').value;
                    const phone = document.getElementById('phone').value;
                    const alamat = document.getElementById('alamat').value;
                    const password = document.getElementById('password').value;
                    const password_confirmation = document.getElementById('confirmation_password').value;

                    fetch('/api/register', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                username: username,
                                email: email,
                                no_telp: phone,
                                alamat: alamat,
                                password: password,
                                password_confirmation: password_confirmation
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.message === 'User successfully registered') {
                                Toastify({
                                    text: "✅ Registrasi Berhasil! Silahkan Login!",
                                    duration: 3000,
                                    gravity: "top",
                                    position: "right", // Posisi kanan atas
                                    style: {
                                        background: "#4CAF50", // Warna hijau
                                    },
                                }).showToast();

                                container.classList.remove("sign-up-mode");
                            } else {
                                Toastify({
                                    text: `🚫 ${data.message || 'Registrasi gagal.'}`,
                                    duration: 3000,
                                    gravity: "top",
                                    position: "right",
                                    style: {
                                        background: "#FF4B2B",
                                    },
                                }).showToast();
                            }
                        })
                        .catch(error => {
                            console.error("Error:", error);
                            Toastify({
                                text: "❌ Terjadi Kesalahan Saat Registrasi!",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: {
                                    background: "#FF4B2B",
                                },
                            }).showToast();
                        });
                });
            }

            const loginButton = document.getElementById('loginButton');
            if (loginButton) {
                loginButton.addEventListener('click', function() {
                    const username = document.getElementById('loginUsername').value.trim();
                    const password = document.getElementById('loginPassword').value.trim();

                    if (!username || !password) {
                        Toastify({
                            text: "⚠️ Username dan Password Harus Diisi!",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: {
                                background: "#FFC107",
                            },
                        }).showToast();
                        return;
                    }

                    fetch('/api/login', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            username: username,
                            password: password
                        })
                    }).then(response => {
                        console.log("API Response:", response);
                        if (!response.ok) {
                            throw new Error('Login gagal. Periksa username dan password.');
                        }
                        return response.json();
                    }).then(data => {
                        console.log("Role dari API:", data.role);
                        if (data.message === 'Login successful' && data.token) {
                            localStorage.setItem('token', data.token);
                            console.log("Token disimpan di localStorage:", localStorage.getItem('token'));
                            if (data.role === 'admin') {
                                // Jika admin, arahkan ke halaman dashboard admin
                                Toastify({
                                    text: "✅ Login Berhasil sebagai Admin🔰! Mengarahkan ke Halaman Admin!",
                                    duration: 3000,
                                    gravity: "top",
                                    position: "right",
                                    style: {
                                        background: "#4CAF50",
                                    },
                                }).showToast();

                                
                                setTimeout(() => {
                                    window.location.href = '/admin'; 
                                }, 3000);
                            } else {
                                // Jika pengguna biasa, arahkan ke halaman utama
                                Toastify({
                                    text: "✅ Login Sukses! Mengarahkan ke Halaman Utama",
                                    duration: 3000,
                                    gravity: "top",
                                    position: "right",
                                    style: {
                                        background: "#4CAF50",
                                    },
                                }).showToast();

                                setTimeout(() => {
                                    window.location.href ='/home'; 
                                }, 3000);
                            }
                        } else {
                            Toastify({
                                text: "🚫 Login Gagal! Silahkan Coba Lagi",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: {
                                    background: "#FF4B2B",
                                },
                            }).showToast();
                        }
                    }).catch(error => {
                        console.error("Error:", error);
                        Toastify({
                            text: "❌ Username / Password masih Salah!",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: {
                                background: "#FF4B2B",
                            },
                        }).showToast();
                    });
                });
            }
        });
    </script>
</body>

</html>