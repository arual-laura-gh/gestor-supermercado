<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MercaMur</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body>
  <!-- Pantallas grandes y medianas -->
<header class="header-desktop d-none d-md-block elnavbar text-white p-3"> 
  <nav class="navbar navbar-expand-lg align-items-center">
    <!-- El href correcto para la página de inicio es la ruta raíz '/' -->
<a href="{{ url('/inicio') }}">
  <img src="{{ asset('fotos/logo.png') }}" alt="logo" width="80"/>
</a>
    <a class="navbar-brand text-white m-0 ms-auto">
      Plataforma interna de MercaMur
    </a>
  </nav>
</header>

<!-- Pantallas pequeñas -->
<header class="header-mobile d-md-none elnavbar text-white p-2"> 
  <nav class="navbar navbar-expand-lg align-items-center justify-content-center justify-content-lg-start">
    
    <a href="{{ url('/inicio') }}" class="mx-auto mx-lg-0"> 
      <img src="{{ asset('fotos/logo.png') }}" alt="logo" width="200" class="logo-responsive img-fluid"/>
    </a>
        <a class="navbar-brand text-white m-0 ms-auto d-md-none">
      Plataforma interna de MercaMur
    </a>

    </nav>
</header>
<main>