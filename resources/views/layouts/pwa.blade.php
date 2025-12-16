<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="ISO-8859-1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'e-Cidade')</title>
    <style>
        :root {
            --ecidade-contass-default-btn-bg: #429566;
            --ecidade-contass-danger-btn-bg: #dc3545;
        }

        body {
            font-family: Arial, Helvetica, serif, sans-serif, verdana;
            font-size: 12px;
            color: #000000;
        }

        body.body-default {
            margin: 0;
            background: #FFFFFF;
        }

        .header {
            background-color: #429566;
            color: white;
            padding: 5px 0;
        }
        .header img {
            max-height: 60px;
            margin-right: 15px;
        }


        .table th {
            background-color: #f8f9fa;
        }

        .menu {
            background-color: rgba(65, 154, 101, 0.73);
        }
        /* Cor dos links */
        .pagination li a.page-link {
            color: #429566; /* azul */
        }

        /* Hover */
        .pagination li a.page-link:hover {
            background-color: #e9ecef;
            color: #429566;
        }

        /* Item ativo */
        .pagination li.active a.page-link {
            background-color: #429566;
            border-color: #429566;
            color: white;
        }

        /* Item desabilitado */
        .pagination li.disabled span.page-link {
            color: #6c757d;
        }

        .navbar-custom-height {
            height: 40px;
        }

    </style>
    <link rel="icon" href="{{ url('pwa/imagem/favicon.png') }} "  type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.15.0/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.15.0/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<!-- Topo com logo e nome do município -->
<header class="header d-flex align-items-center justify-content-center ">
    <div class="container d-flex align-items-center flex-column flex-md-row ">
        <img src="{{ url('pwa/imagem/'.$instituicao->logo) }}" alt="Logo Município" width="250px">
        <div class="d-block d-md-none"><h3 class="p-0"><strong>{{ $instituicao->nomeinst }}</strong></h3></div>
        <div class="d-none d-md-block">
            <div><h3 class="p-0"><strong>{{ $instituicao->nomeinst }}</strong></h3></div>
            <div class="col-sm-10 col-form-label-sm  p-0 ">
                <p class="small p-0 m-0"><strong>Endereço: </strong>{{ $instituicao->ender }} <br>
                <strong>Cidade: </strong> {{ $instituicao->munic }} - {{ $instituicao->uf }}<br>
                <strong>Telefone: </strong> {{ $instituicao->telef }} </p>
            </div>
        </div>
    </div>
</header>
<nav class="navbar navbar-expand-sm navbar-dark menu navbar-custom-height small">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavbar" aria-controls="menuNavbar" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('pwa/regulacao/lista/prioridades') ? 'bg-success border border-success rounded-top' : '' }} active" href="{{ url('/pwa/regulacao/lista/prioridades') }}"><strong>Lista de Procedimentos</strong></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('pwa/regulacao/acompanhamento') || Request::is('pwa/regulacao/acompanhamento/consulta') ? 'bg-success border border-success rounded-top' : '' }} active" href="{{ url('/pwa/regulacao/acompanhamento') }}"><strong>Acompanha Agendamento</strong></a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<body class="body-default no-menu">
<main class="container mt-4" id="app_main_container">
    @include('layouts.flash-messages')
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
