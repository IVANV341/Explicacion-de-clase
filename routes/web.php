<?php  
use Illuminate\Support\Facades\Route;
Route::get('/contacto', function () {
    return view ("formulario");
    
});




Route::get('/', function () {               
    echo "<br>************************* VARIABLES Y TIPOS DE VARIABLES************************* <br>";          
    
    $name = "Oscar Vera"; // String      
    echo $name;      
    $age = rand(18, 60); // CORREGIDO: Cambié el rango para que la condición de adulto mayor funcione       
    $height = 1.86;      
    $isLogin = true; // Variable de tipo boolean True or false     
    
    echo "<br>";     
    echo "Mi nombre es $name tengo $age, mido $height metros <br>";      
    echo "<br>";      
    echo " *************ESTRUCTURAS DE CONTROL****************<br>";       
    
    $message = ""; 
    
    if($age >= 18 && $age <= 40) {         
        $message .= "eres mayor de edad <br>";     
    } else if($age > 40) { // CORREGIDO: Cambié la lógica para que tenga sentido
        $message .= "eres adulto mayor <br>";     
    } else {         
        $message .= "Eres menor de edad <br>";       
    }      
    
    $message .= " " . ($isLogin ? "Ya estas logueado" : "No estas logueado") . "<br>";      
    
    echo $message; 
      
    echo "********************************Funciones******************************* <br><br>";

    // CORREGIDO: Agregué el signo $ a name y corregí la sintaxis
    echo printUser(age: $age, name: $name);

    // CORREGIDO: Sintaxis completa de la función callback
    print_user_with_call_back(name: $name, age: $age, callback: function() {
        echo "Esta es una función callback <br>";
    });

});

// MOVIDO: Las funciones deben estar fuera de la ruta
function printUser(string $name, int $age): string {
    return "El nombre del usuario es $name y su edad es de $age años <br>";
}

function print_user_with_call_back(string $name, int $age, callable $callback): void {
    echo "Soy $name y tengo $age años <br>";
    $callback();
}




echo "*****************Listas y mapas*****************<br><br>";
$lista = ["Oscar", "Vera", 21, true];
echo "Elemento en posición 1: " . $lista[1] . "<br>";

// Array asociativo anidado (mapa)
$listProduct = [
    "Camiseta" => [
        "name" => "Camisa",
        "price" => 20.5,  // Sugerencia: minúscula para consistencia
        "stock" => 100,   // Sugerencia: minúscula para consistencia
        "isActive" => true 
    ],
    "Pantalon" => [
        "name" => "Pantalon",
        "price" => 10.5,
        "stock" => 200,
        "isActive" => true
    ]
];

// Acceso a elementos anidados
echo "Stock de Camiseta: " . $listProduct["Camiseta"]["stock"] . "<br>";
echo "Precio de Pantalón: $" . $listProduct["Pantalon"]["price"] . "<br>";

// Mostrar toda la información de un producto
echo "Producto: " . $listProduct["Camiseta"]["name"] . 
     " - Precio: $" . $listProduct["Camiseta"]["price"] . 
     " - Stock: " . $listProduct["Camiseta"]["stock"] . "<br>";

echo "<br>***********************BUCLES***********************<br>";


   


?> 