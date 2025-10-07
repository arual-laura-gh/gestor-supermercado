</main>

    <!-- Pantallas grandes y medianas -->
<footer class="elfooter footer-blanco d-none d-md-block">
<div class="container-fluid py-3">
<div class="row align-items-center">
    <!-- Texto a la izquierda -->
<div class="texto col-12 col-md-6 text-center text-md-start">
    <p class="mb-0">© <?php echo date('Y'); ?> MercaMur</p>
</div>
    <!-- Logo a la derecha -->
<div class="col-12 col-md-6 text-center text-md-end">
    <img src="{{ asset('fotos/logo.png') }}"  alt="logo" width="80" class="img-fluid d-inline-block"/>
</div>
</div>
</div>
            <div class="row mt-3">
                <div class="col-12">
                    <ul class="nav justify-content-center flex-wrap">
                        <li class="nav-item col-12 col-md text-center">
                            <a href="#" class="nav-link px-0">Política de privacidad</a>
                        </li>
                        <li class="nav-item col-12 col-md text-center">
                            <a href="#" class="nav-link px-0">Cookies</a>
                        </li>
                        <li class="nav-item col-12 col-md text-center">
                            <a href="#" class="nav-link px-0">Tratamiento de datos</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>


<!-- Pantallas pequeñas -->
    <footer class="elfooter footer--mobile d-md-none">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <p class="mb-0">© <?php echo date('Y'); ?> MercaMur</p>
                </div>
                <div class="col-12 text-center mt-2"> 
                    <img src="{{ asset('fotos/logo.png') }}" 
                         alt="logo" 
                         width="200"
                         class="d-block mx-auto img-fluid logo-footer-mobile"/> 
                </div>
            </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <ul class="nav justify-content-center flex-wrap">
                        <li class="nav-item col-12 col-md text-center">
                            <a href="#" class="nav-link px-0">Política de privacidad</a>
                        </li>
                        <li class="nav-item col-12 col-md text-center">
                            <a href="#" class="nav-link px-0">Cookies</a>
                        </li>
                        <li class="nav-item col-12 col-md text-center">
                            <a href="#" class="nav-link px-0">Tratamiento de datos</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>