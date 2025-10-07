@include('inicio.header')

<!-- pantallas grandes -->
<div class="container mt-5">
    <h1 class="mb-4 text-center">Tabla de Productos</h1>
    <a href="{{ route('productos.create') }}" class="btn botonciko mb-3 shadow-sm">Crear Productos</a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="table-responsive d-none d-lg-block">
        <table class="table table-bordered text-center table-striped table-hover rounded overflow-hidden shadow table-dark align-middle">
            <thead class="latabla table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Marca</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Stock</th>
                    <th scope="col">Imagen</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->marca }}</td>
                    <td>{{ $producto->precio }} €</td>
                    <td>{{ $producto->stock }}</td>
                    <td>
                        @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen de {{ $producto->nombre }}" class="img-thumbnail" style="width: 100px; height: auto;">
                        @else
                            <span class="text-muted">No hay imagen</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('productos.edit', $producto->id) }}" class="btn verde btn-sm">Editar</a>
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn cancelar btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?');">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
 <a href="{{ route('inicio.inicio') }}" class="btn botonciko mb-3 shadow-sm">Atrás</a>

    <!-- pantallas medianas y pequeñas -->
    <div class="d-lg-none">
        @foreach ($productos as $producto)
            <div class="card bg-dark text-white mb-3 shadow">
                <div class="card-body">
                    <p><strong>ID:</strong> {{ $producto->id }}</p>
                    <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
                    <p><strong>Marca:</strong> {{ $producto->marca }}</p>
                    <p><strong>Precio:</strong> {{ $producto->precio }} €</p>
                    <p><strong>Stock:</strong> {{ $producto->stock }}</p>
                    
                    @if($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen de {{ $producto->nombre }}" class="img-thumbnail mb-3" style="width: 100px; height: auto;">
                    @else
                        <span class="text-muted">No hay imagen</span>
                    @endif 
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('productos.edit', $producto->id) }}" class="btn verde btn-sm flex-fill">Editar</a>
                        
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="flex-fill">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn cancelar btn-sm w-100" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?');">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center">
        {{ $productos->links('pagination::bootstrap-5') }}
    </div>
</div>

@include('inicio.footer')