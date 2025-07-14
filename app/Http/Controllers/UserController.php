<?php

// Dentro de un controlador, un Job, un Service, etc.
// Donde necesites buscar un usuario por un ID que viene del usuario (por ejemplo, desde un formulario o URL)
use App\Models\User; // Asegúrate de importar tu modelo User

class UserController extends Controller
{
    public function show($id)
    {
        // El $id viene de la URL, que es una entrada del usuario
        // Laravel automáticamente protege esto con PDO y sentencias preparadas.
        $user = User::find($id); // Esto es SEGURO contra inyección SQL

        if (!$user) {
            abort(404);
        }

        return view('users.show', ['user' => $user]);
    }

    public function search(Request $request)
    {
        // $searchQuery viene de un campo de texto de un formulario
        $searchQuery = $request->input('query');

        // Laravel automáticamente protege esto.
        $results = User::where('name', 'LIKE', '%' . $searchQuery . '%')
                      ->orWhere('email', 'LIKE', '%' . $searchQuery . '%')
                      ->get(); // Esto es SEGURO contra inyección SQL

        return view('users.search_results', ['results' => $results]);
    }
}
