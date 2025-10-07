@include('inicio.header')

<div class="parrafo container my-5">
    <h1>MercaMur</h1>
    <p>Selecciona una opción para comenzar</p>
    <div class="menu-recuadro">
        <ul>
            <li><a href="{{ route('productos.index') }}">Gestionar Productos</a></li>
            <li><a href="#">Gestionar Empleados</a></li>
            <li><a href="#">Gestionar Ventas</a></li>
            <li><a href="#">Gestionar Detalles de Ventas</a></li>
        </ul>
    </div>
</div>


<div class="parrafo container my-5">
    <p>Es necesario conectar este proyecto a una base de datos para que funcione</p>
</div>

@include('inicio.footer')