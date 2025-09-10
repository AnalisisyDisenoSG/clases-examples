<?php
class Carrera {
    public string $nombre;
    public int $duracion;
    public string $titulo;
    public array $cursos = [];
    
    public function __construct(string $nombre, int $duracion, string $titulo) {
        $this->nombre = $nombre;
        $this->duracion = $duracion;
        $this->titulo = $titulo;
    }
}

class Curso {
    public string $nombre;
    public string $codigo;
    public Carrera $carrera;
    
    public function __construct(string $nombre, string $codigo) {
        $this->nombre = $nombre;
        $this->codigo = $codigo;
        
    }
}

$carrera1 = new Carrera("Ingenieria en Sistemas", 5, "Ingeniero en Sistemas");
$curso = new Curso("Programacion I", "ISW101");
$curso->carrera = $carrera1;
$carrera1->cursos[] = $curso;
//echo $curso->carrera->nombre; // Ingenieria en Sistemas
class Pais {
    public string $nombre;
    public string $codigo;
    
    public function __construct(string $nombre, string $codigo) {
        $this->nombre = $nombre;
        $this->codigo = $codigo;
    }
}
class Estudiante{
    public string $nombre;
   public Pais $paisOrigen;

    public function __construct(string $nombre, Pais $paisOrigen) {
        $this->nombre = $nombre;
        $this->paisOrigen = $paisOrigen;
    }
}

$pais = new Pais("Argentina", "AR");
$estudiante = new Estudiante("Juan Perez", $pais);
//echo $estudiante->paisOrigen->nombre; // Argentina
//echo $pais->estudiante; // Argentina

class Empleado {
    public string $nombre;
    public Empleado|null $jefe;

    public function __construct(string $nombre, Empleado|null $jefe = null) {
        $this->nombre = $nombre;
        $this->jefe = $jefe;
       
    }
}

class Categoria {
    public string $nombre;

    public function __construct(string $nombre) {
        $this->nombre = $nombre;
    }
}

class Producto {
    public string $nombre;
    public float $precio;
    public Categoria $categoria;

    public function __construct(string $nombre, float $precio, Categoria $categoria) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->categoria = $categoria;
    }
}
$categoria = new Categoria("Electronica");
$producto = new Producto("Smartphone", 699.99, $categoria);

class Capitulo {
    public string $titulo;
    public int $numero;

    public function __construct(string $titulo, int $numero) {
        $this->titulo = $titulo;
        $this->numero = $numero;
       
    }
}
class Libro {
    public string $titulo;
    public string $autor;
    public array $capitulos = [];

    public function __construct(string $titulo, string $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        
    }

    public function agregarCapitulo(string $titulo, int $numero) {
        $capitulo = new Capitulo($titulo, $numero);
        $this->capitulos[] = $capitulo;
    }

    public function __destruct() {
        unset($this->capitulos);
        echo "El libro '{$this->titulo}' ha sido destruido.<br>";
    }


}

$libro = new Libro("Aprendiendo PHP", "Carlos Gomez");
$libro->agregarCapitulo("Introduccion a PHP", 1);
$libro->agregarCapitulo("Programacion Orientada a Objetos", 2);
echo count($libro->capitulos); 

// Otro Ejemplo de composición

// Clase Motor (objeto contenido)
class Motor {
    public function __construct() {
        echo "Motor creado.<br>";
    }

    public function arrancar() {
        echo "Motor arrancado.<br>";
    }

    public function __destruct() {
        echo "Motor destruido.<br>";
    }
}

// Clase Coche (objeto principal o "dueño")
class Coche {
    private $motor;

    public function __construct() {
        // La composición se demuestra aquí, el Coche crea el Motor
        // y este no puede existir por sí solo fuera del Coche.
        $this->motor = new Motor();
        echo "Coche creado.<br>";
    }

    public function encender() {
        $this->motor->arrancar();
        echo "Coche encendido.<br>";
    }

    public function __destruct() {
        // Cuando el Coche se destruye, el Motor también lo hace
        // porque su ciclo de vida depende del Coche.
        unset($this->motor);
        echo "Coche destruido.<br>";
    }
}

// Crear una instancia de Coche
$miCoche = new Coche();

// Llamar a un método para demostrar la funcionalidad
$miCoche->encender();

echo "-----------------------------<br>";

// Cuando el script termina, el objeto Coche es destruido
// y, por composición, el objeto Motor también lo es.
?>
