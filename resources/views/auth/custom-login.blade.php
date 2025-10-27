<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAH Dashboard - Login</title>
    
    {{-- Ikon Boxicons --}}
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <style>
        /* FONT IMPORT DAN RESET */
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900;&display=swap");
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif !important;
        }

        /* BODY/PAGE STYLING (Background map.png) */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            
            /* Background map.png */
            background: url('{{ asset('images/background.jpg') }}') no-repeat; 
            background-size: cover;
            background-position: center;
        }
        
        /* WRAPPER STYLING (FROSTED GLASS EFFECT) */
        .wrapper {
            width: 90%; 
            max-width: 420px; 
            
            /* Background Putih Transparan agar blur berfungsi */
            background: rgba(255, 255, 255, 0.1); 
            
            border: 2px solid rgba(255, 255, 255, .5); 
            backdrop-filter: blur(5px); 
            -webkit-backdrop-filter: blur(10px);

            box-shadow: 0 0 10px rgba(0, 0, 0, .2);
            color: #fff; 
            border-radius: 30px;
            padding: 40px 40px;
        }

        /* LOGO KUSTOM */
        .logo-center {
            display: block; 
            margin: 0 auto 50px auto; 
            width: 50%; 
            max-width: 150px;
        }

        /* INPUT FIELD KUSTOM */
        .input-box {
            position: relative;
            width: 100%;
            height: 60px;
            margin: 15px 0;
        }
        .input-box input {
            width: 100%;
            height: 100%;
            background: transparent;
            border: 2px solid rgb(255, 255, 255);
            border-radius: 40px;
            color: #fff;
            padding: 20px 45px 20px 20px;
            outline: none;
            box-shadow: none; 
        }
        .input-box input::placeholder{
            color: aliceblue;
        }
        .input-box i {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }
        
        /* REMEMBER FORGOT & LINK */
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            font-size: 14.5px;
            margin: 10px 0 15px;
            color: #fff;
        }
        .remember-forgot label, .remember-forgot a {
            color: #fff;
        }
        .remember-forgot label input {
            accent-color: #fff;
        }

        /* BUTTON LOGIN */
        .btn {
            width: 100%;
            height: 45px;
            background: #fff;
            border: none;
            outline: none;
            border-radius: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
            cursor: pointer;
            font-size: 16px;
            color: #333;
            font-weight: 600;
        }
        
        /* REGISTER LINK */
        .register-link {
            font-size: 14.5px;
            text-align: center;
            margin: 20px 0 15px;
        }
        .register-link p a{
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link p a:hover{
            text-decoration: underline;
        }
    </style>
</head>
<body>
    @php
        $loginUrl = url(config('adminlte.login_url', 'login'));
        $registerUrl = url(config('adminlte.register_url', 'register'));
        $passResetUrl = url(config('adminlte.password_reset_url', 'password/reset'));
    @endphp

    <div class="wrapper">
        <form action="{{ $loginUrl }}" method="post">
            @csrf

            {{-- LOGO GAMBAR ANDA --}}
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-center"/>
            
            {{-- USERNAME/EMAIL FIELD --}}
            <div class="input-box">
                <input type="email" name="email"
                    value="{{ old('email') }}" placeholder="Username" required autofocus>
                <i class='bx bx-user' ></i> 
            </div>
            @error('email')
                <div style="color: yellow; font-size: 12px; margin-top: -10px;">{{ $message }}</div>
            @enderror

            {{-- PASSWORD FIELD --}}
            <div class="input-box">
                <input type="password" name="password"
                    placeholder="Password" required>
                <i class='bx bx-lock' ></i> 
            </div>
            @error('password')
                <div style="color: yellow; font-size: 12px; margin-top: -10px;">{{ $message }}</div>
            @enderror
            
            {{-- REMEMBER & FORGOT PASSWORD --}}
            <div class="remember-forgot">
                <label>
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}> Remember me
                </label>
                @if(config('adminlte.allow_forgot_password'))
                    <a href="{{ $passResetUrl }}">Forgot Password</a>
                @endif
            </div>

            {{-- BUTTON LOGIN --}}
            <button type="submit" class="btn">Login</button>

            {{-- REGISTER LINK --}}
            <div class="register-link">
                @if(config('adminlte.allow_register'))
                    <p>Don't have an account? <a href="{{ $registerUrl }}">Register</a></p>
                @endif
            </div>
        </form>
    </div>
</body>
</html>