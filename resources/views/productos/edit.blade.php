@include('inicio.header')

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow rounded">
                    <div class="latabla card-header text-white text-center">
                        <h2 class="card-title mb-0">Editar Producto</h2>
                    </div>
                    <div class="card-body bg-dark text-white">
                        <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $producto->nombre }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="marca" class="form-label">Marca</label>
                                <input type="text" class="form-control" id="marca" name="marca" value="{{ $producto->marca }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="precio" class="form-label">Precio</label>
                                <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="{{ $producto->precio }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="stock" name="stock" value="{{ $producto->stock }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="imagen" class="form-label">Imagen actual</label>
                                @if($producto->imagen)
                                    <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen actual" class="img-thumbnail d-block mb-2" style="max-width: 150px;">
                                @else
                                    <p>No hay imagen para este producto.</p>
                                @endif
                                
                                <label for="imagen" class="form-label">Subir nueva imagen (opcional)</label>
                                <input type="file" class="form-control" id="imagen" name="imagen">
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn botonciko mt-3">Actualizar Producto</button>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="{{ route('productos.index') }}" class="btn atras mt-2">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@include('inicio.footer')