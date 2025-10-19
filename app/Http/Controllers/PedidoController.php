<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedidos;
use Illuminate\Validation\ValidationException;
use App\Models\Usuarios;

use Illuminate\Support\Facades\Log;

class PedidoController extends Controller
{
    // Crear pedido
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'producto' => 'required|string|max:200',
                'cantidad' => 'required|integer|min:1',
                'total' => 'required|numeric|min:0',
                'user_id' => 'required|integer|exists:usuarios,id',
            ]);

            // Crear usando eloquent
            $pedido = Pedidos::create($validated);

            return response()->json([
                'message' => 'Pedido creado exitosamente',
                'pedido' => $pedido
            ], 201); // 201 Created
        } catch(ValidationException $e) {
            return response()->json([
                'message' => 'Validation data failed',
                'errors' => $e->errors()
            ], 422); // 422 Unprocessable Entity
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    // 2. Recupera todos los pedidos asociados al usuario con ID 2.
    public function getByUser($id)
    {
        try {
            $usuario = Usuarios::with('pedidos')->find($id);
            if (!$usuario) {
                return response()->json(['message' => 'Usuario no encontrado'], 404);
            }

            return response()->json([
                'usuario' => $usuario->only(['id', 'nombre', 'correo']),
                'pedidos' => $usuario->pedidos,
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    // 3. Obtén la información detallada de los pedidos, incluyendo el nombre y correo 
    // electrónico de los usuarios.  
    public function index(Request $request)
    {
        try {
            $limit = $request->query('limit', 5);

            $pedidos = Pedidos::with('usuario:id,nombre,correo')
                ->orderBy('created_at', 'asc')
                ->paginate($limit);

            return response()->json($pedidos);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    // 4. Recupera todos los pedidos cuyo total esté en el rango de $100 a $250. 
    public function filterByTotalRango(Request $request)
    {
        try {
            $min = $request->query('min', 100);
            $max = $request->query('max', 250);
            $limit = $request->query('limit', 10);

            $pedidios = Pedidos::with('usuario:id,nombre,correo')
                ->whereBetween('total', [$min, $max])
                ->orderBy('total', direction: 'asc')
                ->paginate($limit);

            return response()->json($pedidios);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    // 6. Calcula el total de registros en la tabla de pedidos para el usuario con ID 5. 
    public function countByUser($id)
    {
        try {
            $usuario = Usuarios::find($id);
            if (!$usuario) {
                return response()->json(
                ['message' => 'Usuario no encontrado'
                ], 404);
            }

            $count = Pedidos::where('user_id', $id)->count();

            return response()->json([
                'usuario' => $usuario,
                'total_pedidos' => $count
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }


    // 7. Recupera todos los pedidos junto con la información de los usuarios, ordenándolos 
    // de forma descendente según el total del pedido.
    public function getAllOrderedByTotal()
    {
        try {
            $pedidos = Pedidos::with('usuario:id,nombre,correo')
                ->orderBy('total', 'desc')
                ->get();

            return response()->json([
                'message' => 'Pedidos obtenidos exitosamente',
                'pedidos' => $pedidos
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    // 8. Obtén la suma total del campo "total" en la tabla de pedidos.
    public function sumTotal()
    {
        try {
            $suma = Pedidos::sum('total');

            return response()->json([
                'message' => 'Suma total obtenida',
                'suma_total' => $suma
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    // 9. Encuentra el pedido más económico, junto con el nombre del usuario asociado.
    public function getMenorTotalUser()
    {
        try {
            $pedido = Pedidos::with('usuario')
                ->orderBy('total', 'asc')
                ->first();

            if (!$pedido) {
                return response()->json(['message' => 'No hay pedidos'], 404);
            }

            return response()->json($pedido);

        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    // 10. Obtén el producto, la cantidad y el total de cada pedido, agrupándolos por usuario. 
    public function groupByPedidosUsuario()
    {
        try {
            $usuarios = Usuarios::with('pedidos:producto,cantidad,total,user_id')
                ->get(['id', 'nombre', 'correo']);

            return response()->json($usuarios);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'An error failed',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }
}
