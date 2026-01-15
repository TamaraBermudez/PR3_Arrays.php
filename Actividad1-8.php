<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad 1</title>

</head>

<body>
    <?php
        //para saber cuantos parametros recibe es lo q esta dentro de los parentensis y separados por ,
        //(string $separator, int $numeros, ...)
        //PHP_INT_MAX valor fijo



        echo "<h1> Ejercicio 1</h1>";

        $datos = array("nombre" => "Tamara", "apellido" => "Bermudez", "edad" => "18", "ciudad" => "Barcelona");

        //el counter es el contador para que los datos vaya poniendo dato1, dato2, dato3 y asi...
        //aqui lo estas declarando
        $counter = 1;

        foreach($datos as $value){

            //sería como el system, lo q se escribirá
            echo "dato " . $counter . "º:" . $value ."<br>";

            //aqui haces q funcione con el ++ para q se sume
            $counter++;
        }



        echo "<h1> Ejercicio 2</h1>";

        //recorre la lista datos, en cada vuelta saca el key q es el indice (nom, edad, 0, 1)
        // y saca tambien el value q es el valor asociado a ese indice (Juan, 30, manzana)
        // y x ultimo imprime x pantalla el valor value

        foreach ($datos as $key =>$value){
            echo "$key: $value <br>";
        }



        echo "<h1> Ejercicio 3</h1>";

        //en este ejercicio hay q cambiar el 23 x el 24

        //aqui cambiamos la edad x 24
        $datos["edad"] = 19;

        //como se suma 1 pues contador = 1
        $counter = 1;
        
        //ahora recorre los datos (edad) y en cada vuelta saca el valor
        foreach ($datos as $value) {
        
        //aqui se escribe lo q se tiene q ver yya
        echo "dato " . $counter++ . "º: " . "$value <br>";
        }
        

        echo "<h1> Ejercicio 4</h1>";
        
        //el unset elimina de los datos la ciudad, asi lo pide el ejercico
        unset($datos["ciudad"]);

        //indica q tipo es la variable (si es String, int, array o objeto)
        //muestra el contenido real, el tamaño y los elementos internos
        var_dump($datos);



        echo "<h1> Ejercicio 5</h1>";
        //aqui no tratamos un array, sino un String

        //estas son las letras q usaremos
        $letters = "z,x,h,y,t,k";

        //para dividir una cadena de texto en partes y guardarlos individualmente 
        //explode toma la cadena y la rompe, sería como un separador 
        //letter es lo q contiene la cadena de texto q queremos dividir
        //"," es el separador, dnd ve la coma es donde separará
        //letters_array es la variable donde se guarda el resultado q es una lista.
        $letters_array= explode(",",$letters);

        //ordena los elementos la r significa inverso significa q se ordena descendente, al reves
        //si son num ordena del mas grande al pequeño y si son letras, alfabeticamente al reves
        //modifica el array
        rsort($letters_array);

        //contar el numero de elementos q hay dentro de una lista y guardar ese numero en una nueva variable
        //count cuenta cuantos valores o elementos individuales contiene el array
        $count = count($letters_array);

        //recorre la lista (letters_array) y mostrar cada numero de ranking descendente 
        for ($i=0; $i < $count; $i++){
         $rank = $count - $i;
         $letters = $letters_array[$i];

         echo "letter " .$rank . "º. " . $letters. "<br>";

        }


        echo "<h1> Ejercicio 6</h1>";
        //Aqui apuntamos las notas de cada alumno
        $alumnos = ["Miguel" => 10, " Luís" => 5, " Marta" => 8.5, " Isabel" => 6.1, " Pepe" => 3];
        
        //hacemos q se escriba esto, como si fuera un system
        echo "Notas de los estudiantes: ";

        //el foreach para que recorra las notas de los alumnos
        foreach ($alumnos as $key => $value) {
            echo "$key: $value ";
        }
        //el arsort q es para ordenar el array de forma ascendente (mayor a menor)
        arsort($alumnos);

        //lo mismo como si fuera un system
        echo "<br><br>Notas ordenadas de mayor a menor:";

        //y otro foreach que recorre las notas de los alumnos y muestra cada valor q contiene
        foreach ($alumnos as $key => $value) {
            echo "$key: $value ";
        }


        echo "<h1> Ejercicio 7</h1>";

        $alumnos = ["Miguel" => 7.5, "Luís" => 9.2, "Marta" => 4.8, "Isabel" => 8, "Pepe" => 1.8];

        //aqui calcula la media con estas dos filas. 
        $suma_notas = array_sum($alumnos);
        $numero_alumnos = count($alumnos);

        // La media sin formatear, que usaremos para la comparación
        $media_sin_formato = $suma_notas / $numero_alumnos;

        // esto es pa q los muestre con los 2 decimales q pide
        $media_formateada = number_format($media_sin_formato, 2);
        //notas del ejemplo
        echo "Media de las notas: " . $media_formateada . "<br>"; 

        echo "Alumnos con nota por encima de la media:<br>";

        // aqui muestra la media del alumno, recorre los alumnos los nombres y de ahi saca la nota
        foreach ($alumnos as $nombre => $nota) {
            if ($nota > $media_sin_formato) {

        echo $nombre . "<br>";
            }
        }


        echo "<h1> Ejercicio 8</h1>";
        $notes = [
            "Ana" => 6.8,
            "Beto" => 3.2,
            "Carlos" => 2.7,
            "Diana" => 7.2,
        ];

        //Inicializar las variables para almacenar la nota mas alta y el nom del mjr alumno
        $mejorNota = 0;
        $mejorAlumno = '';

        //ahora buscas la nota + alta y el nom

        foreach ($notes as $student => $note){
            if ($note > $mejorNota){
                $mejorNota = $note;
                $mejorAlumno = $student;
            }        
        }

        echo "La nota mas alta es $mejorNota y el nombre es $mejorAlumno" . '<br>';
    ?>
</body>
</html>