<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Muestra la lista de contactos.
     */
public function index()
{
    // Obtiene todos los productos, los ordena por nombre y los pagina
    $productos = Producto::orderBy('nombre', 'asc')->paginate(10);
    
    return view('productos.index', compact('productos'));
}

    /**
     * Muestra el formulario para crear un nuevo contacto.
     */
    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        // 1. Valida los datos y los asigna a una variable
        $request->validate([
    'nombre' => ['required', 'string', 'max:20'],
    'marca' => ['required', 'string', 'max:20'],
    'precio' => ['required', 'numeric'],
    'stock' => ['required', 'integer'],
    'imagen' => ['required', 'image', 'max:2048'],
        ]);
        // 2. Manejo de la imagen
        $path = $request->file('imagen')->store('productos', 'public');
        // 3. Crea el contacto usando la data validada
        Producto::create([
            'nombre' => $request->nombre,
            'marca' => $request->marca,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'imagen' => $path // Guardamos la ruta devuelta por store()
        ]);
        // 4. Redirección
        return redirect()->route('productos.index')->with('success', '¡Producto creado exitosamente!');
    }

    /**
     * Muestra el formulario para editar un contacto existente.
     */
    public function edit(Producto $producto)
    {
        return view('productos.edit', ['producto' => $producto]);
    }

    /**
     * Actualiza un contacto en la base de datos.
     */
    public function update(Request $request, Producto $producto)
    {
        // 1. Validación (la imagen es opcional en la actualización)
        $request->validate([
            'nombre' => 'required|string|max:20',
            'marca' => 'required|string|max:20',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $path = $producto->imagen; // Mantenemos la imagen antigua por defecto

        // 2. Si se sube una nueva imagen...
        if ($request->hasFile('imagen')) {
            // ...borramos la imagen antigua.
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            // ...y guardamos la nueva.
            $path = $request->file('imagen')->store('productos', 'public');
        }

        // 3. Actualización del registro
        $producto->update([
            'nombre' => $request->nombre,
            'marca' => $request->marca,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'imagen' => $path // Guardamos la ruta devuelta por store()
        ]);

        // 4. Redirección
        return redirect()->route('productos.index')->with('success', '¡Producto actualizado exitosamente!');
    }

    /**
     * Elimina el contacto de la base de datos.
     */
    public function destroy(Producto $producto)
    {
        // Elimina la imagen del almacenamiento antes de borrar el registro
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }
        $producto->delete();
        return redirect()->route('productos.index')->with('success', '¡Producto eliminado exitosamente!');
    }
}
