<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task CRM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8f9fc;
            font-family:'Segoe UI',sans-serif;
        }

        .sidebar{
            width:260px;
            min-height:100vh;
            background:linear-gradient(
                180deg,
                #845EC2,
                #D65DB1,
                #FF6F91
            );
            color:white;
        }

        .sidebar h3{
            font-weight:800;
        }

        .sidebar .nav-link{
            color:white;
            border-radius:12px;
            padding:12px 15px;
            margin-bottom:8px;
            transition:all .3s ease;
        }

        .sidebar .nav-link:hover{
            background:rgba(255,255,255,.20);
            transform:translateX(5px);
        }

        .topbar{
            background:white;
            border-bottom:4px solid #D65DB1;
        }

        .navbar-brand{
            color:#845EC2 !important;
            font-weight:700;
        }

        .content-area{
            padding:30px;
        }

        .card{
            border:none;
            border-radius:18px;
            box-shadow:0 8px 25px rgba(0,0,0,.08);
        }

        .btn{
            border-radius:10px;
            font-weight:600;
        }

        .btn-primary{
            background:linear-gradient(
                45deg,
                #845EC2,
                #D65DB1
            );
            border:none;
        }

        .btn-primary:hover{
            background:linear-gradient(
                45deg,
                #744db1,
                #c94ca2
            );
        }

        .btn-warning{
            background:#FFC75F;
            border:none;
            color:#000;
        }

        .btn-danger{
            background:#FF6F91;
            border:none;
        }

        .btn-success{
            background:#FF9671;
            border:none;
        }

        .table{
            overflow:hidden;
            border-radius:12px;
        }

        .table th{
            background:#f1f3f9;
            color:#444;
        }

        .github-link{
            color:white;
            text-decoration:none;
            font-weight:600;
            transition:.3s;
        }

        .github-link:hover{
            color:#F9F871;
        }

        .footer-sidebar{
            margin-top:auto;
        }
    </style>
</head>
<body>

<div class="d-flex">

    <aside class="sidebar p-4 d-flex flex-column">

        <h3>CRM</h3>

        <hr>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link">
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('clientes.index') }}" class="nav-link">
                    Clientes
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('tarefas.index') }}" class="nav-link">
                    Tarefas
                </a>
            </li>

        </ul>

        <div class="footer-sidebar">

            <hr class="text-white">

            <small class="text-white-50 d-block text-center mb-2">
                Desenvolvido por
            </small>

            <a
                href="https://github.com/Larissa-Pereira-Rodrigues"
                target="_blank"
                class="github-link d-block text-center"
            >
                @Larissa-Pereira-Rodrigues
            </a>

        </div>

    </aside>

    <div class="flex-grow-1">

        <nav class="navbar topbar px-4 shadow-sm">

            <div class="container-fluid">

                <span class="navbar-brand">
                    Painel Administrativo
                </span>


            </div>

        </nav>

        <main class="content-area">
            @yield('content')
        </main>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>