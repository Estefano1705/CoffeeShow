<div class="logo-grid">
    <?php
    // Carpeta que contiene las imágenes
    $carpeta = "assets/img/logos";

    // Verificar si la carpeta existe
    if (is_dir($carpeta)) {
        // Obtener elementos de la carpeta como un array
        $archivos = scandir($carpeta);

        // Filtrar solo las imágenes válidas
        $imagenes = array_filter($archivos, function ($archivo) use ($carpeta) {
            return in_array(pathinfo($archivo, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'svg']);
        });

        // Definir un orden personalizado basado en nombres sin extensión
        $ordenPersonalizado = [
            'nescafe',
            'minerva',
            'nutri',
            'naturesheart',
            'orasi',
            'huana',
            'traviesa',
            'roveta',
            'strallo',
            'sinners',
            'legacy',
            'pacari',
            'conraices',
            'irene',
            'cherie',
            'tamal',
            'janos'
        ];
        // Orden deseado (sin extensiones)

        // Ordenar las imágenes según los nombres base (sin extensiones)
        usort($imagenes, function ($a, $b) use ($ordenPersonalizado) {
            // Obtener el nombre base de cada archivo
            $nombreA = pathinfo($a, PATHINFO_FILENAME);
            $nombreB = pathinfo($b, PATHINFO_FILENAME);

            // Determinar las posiciones según el orden personalizado
            $posA = array_search($nombreA, $ordenPersonalizado);
            $posB = array_search($nombreB, $ordenPersonalizado);

            // Si no está en el orden personalizado, colocarlo al final
            $posA = ($posA === false) ? PHP_INT_MAX : $posA;
            $posB = ($posB === false) ? PHP_INT_MAX : $posB;

            return $posA - $posB;
        });

        // Generar el HTML con las imágenes en el orden deseado
        foreach ($imagenes as $imagen) {
            echo '<a class="logo-item" href="#" aria-label="' . pathinfo($imagen, PATHINFO_FILENAME) . '">';
            echo '<img loading="lazy" src="' . $carpeta . '/' . $imagen . '" alt="' . pathinfo($imagen, PATHINFO_FILENAME) . '">';
            echo '</a>';
        }
    } else {
        echo "La carpeta no existe.";
    }
    ?>
</div>