<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voluntrack - Welcome</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .nv-color {
            background-color: rgb(160, 31, 31);
        }

        .redcross-icon {
            width: 40px;
            height: auto;
        }

        .welcome-title {
            color: rgb(160, 31, 31);
            font-weight: bold;
        }

        /* Responsive heading */
        @media (max-width: 576px) {
            .welcome-title {
                font-size: 40px !important;
            }
            .welcome-subtitle {
                font-size: 18px !important;
            }
            .btn-enter {
                font-size: 18px !important;
                padding: 10px 25px !important;
            }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .welcome-title {
                font-size: 60px !important;
            }
            .welcome-subtitle {
                font-size: 20px !important;
            }
            .btn-enter {
                font-size: 22px !important;
                padding: 12px 35px !important;
            }
        }
    </style>
</head>
<body class="bg d-flex flex-column" style="background-color: #CED5DB; min-height: 100vh;">

    <nav class="nv-color navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand text-white d-flex align-items-center" href="#">
                <img class="redcross-icon me-2" src="{{ asset('images/redcross_logo.png') }}" alt="Logo">
                <span class="d-none d-sm-inline" style="font-size: 30px;">Voluntrack</span>
            </a>
        </div>
    </nav>

    <div class="container d-flex flex-column justify-content-center align-items-center py-5" style="flex: 1;">
        <div class="text-center px-3">
            <h1 class="welcome-title display-1 mb-3">
                Welcome to Voluntrack
            </h1>
            <p class="welcome-subtitle" style="font-weight: 500; margin-top: 15px;">
                <!-- Optional subtitle text -->
            </p>
        </div>

        <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
            <a href="{{ route('login') }}" class="btn btn-lg text-white btn-enter" 
               style="background-color: rgb(160, 31, 31); border-radius: 12px; font-weight: bold;">
               Enter
            </a>
        </div>  
    </div>

</body>
</html>
