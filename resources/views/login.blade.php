<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VolunTrack</title>

<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
    body {
        background-color: #CED5DB;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding-top: 30px;
    }

    .logo-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .logo-title img {
        height: 80px;
        margin-bottom: 10px;
    }

    .logo-title h1 {
        color: rgb(160,31,31);
        font-weight: bold;
    }

    .card-login, .card-signup {
        width: 100%;
        max-width: 500px;
        background-color: rgb(160,31,31);
        color: white;
        border-radius: 15px;
        padding: 30px 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        margin-bottom: 15px;
    }

    .card-login h2, .card-signup h2 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: bold;
        font-size: 26px;
    }

    .form-control {
        height: 45px;
        font-size: 16px;
    }

    .btn-login, .btn-signup {
        width: 100%;
        background-color: white;
        color: rgb(160,31,31);
        font-weight: bold;
        border: none;
        padding: 10px;
        border-radius: 8px;
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: gray;
        font-size: 18px;
    }

    .create-btn {
        margin-bottom: 30px;
        font-weight: bold;
        color: rgb(160,31,31);
        background-color: white;
        padding: 8px 15px;
        border-radius: 8px;
        border: none;
    }

    /* Alerts */
    .alert {
        border-radius: 10px;
        padding: 10px;
        margin-top: 10px;
        transition: opacity 0.5s ease;
    }

    @media (max-width: 480px) {
        .card-login, .card-signup {
            padding: 20px 15px;
        }
        .logo-title h1 {
            font-size: 40px;
        }
        .btn-login, .btn-signup, .create-btn {
            font-size: 16px;
        }
        .form-control {
            font-size: 14px;
            height: 40px;
        }
    }
</style>
</head>
<body>

<div class="logo-title">
    <img src="{{ asset('images/redcross_logo.png') }}" alt="Red Cross Logo">
    <h1>VolunTrack</h1>
</div>

<!-- LOGIN CARD -->
<div id="loginform" class="card-login">
    <h2>Login to VolunTrack</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3 position-relative">
            <input type="text" name="email" class="form-control rounded" placeholder="Email / Username" required>
        </div>
        <div class="mb-3 position-relative">
            <input type="password" name="password" id="password" class="form-control rounded" placeholder="Password" required>
            <i class="bi bi-eye toggle-password" onclick="togglePassword(this)"></i>
        </div>
        <button type="submit" class="btn-login">Login</button>

        <p class="text-center mt-3">
            <a href="#" class="text-white" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password?</a>
        </p>

        <!-- Alerts -->
        @if ($errors->login->any())
            <div class="alert alert-danger text-center">
                @foreach ($errors->login->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif

        @if (session('status'))
            <div class="alert alert-success text-center">{{ session('status') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif
    </form>
</div>

<!-- CREATE ACCOUNT BUTTON -->
<div class="text-center">
    <button class="create-btn" id="create_btn" onclick="signup()">Create Account</button>
</div>

<!-- SIGNUP CARD -->
<div id="signupform" class="card-signup d-none">
    <h2>Create Account</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-2">
            <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
        </div>
        <div class="mb-2">
            <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
        </div>
        <div class="mb-2">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-2">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-2">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-2">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
        </div>
        <div class="mb-3">
            <select name="service" class="form-select" required>
                <option value="" disabled selected>Select a Red Cross Service</option>
                <option value="Blood">Blood</option>
                <option value="Health">Health</option>
                <option value="Safety">Safety</option>
                <option value="Red Cross Youth">Red Cross Youth</option>
            </select>
        </div>

        <div class="mt-3 mb-4 text-center">
            By creating an account, you acknowledge that you have read and agree to our
            <a href="{{ route('terms') }}" style="color: #eb8758ff;">Terms and Conditions</a>.
        </div>

        <button type="submit" class="btn-signup">Create Account</button>
        <button type="button" class="btn-signup mt-2" onclick="cancelCreate()">Back</button>

        <!-- Alerts for signup -->
        @if ($errors->register->any())
            <div class="alert alert-danger text-center mt-2">
                @foreach ($errors->register->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <script>
                    signup(); 
                </script>
            </div>
        @endif
    </form>
</div>

<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 shadow">
      <div class="modal-header nv-color text-white">
        <h5 class="modal-title" id="forgotPasswordLabel">Forgot Password</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('password.email') }}">
          @csrf
          <div class="mb-3">
            <label for="email" class="form-label">Enter your registered email and we'll send you a temporary password.</label>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
          </div>
          <button type="submit" class="btn btn-danger w-100">Confirm</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

<script>
    let loginform = document.getElementById('loginform');
    let signupform = document.getElementById('signupform');
    
    let create_btn = document.getElementById('create_btn');

    function signup() {
        loginform.classList.add('d-none');
        create_btn.classList.add('d-none');
        signupform.classList.remove('d-none');
    }

    function cancelCreate() {
        signupform.classList.add('d-none');
        create_btn.classList.remove('d-none');
        loginform.classList.remove('d-none');
    }

    function togglePassword(icon) {
        const passwordInput = document.getElementById('password');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500); // remove after fade effect
    });
}, 4000);
</script>
</body>
</html>
