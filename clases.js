class Carrera {
    nombre;
    duracion;
    titulo;
    cursos = [];
    constructor(nombre, duracion, titulo) {
        this.nombre = nombre;
        this.duracion = duracion;
        this.titulo = titulo;
    }
}

class Curso {
    nombre;
    codigo;
    carrera;
    constructor(nombre, codigo, carrera) {
        this.nombre = nombre;
        this.codigo = codigo;
        this.carrera = carrera;
    }
}

let carrera1 = new Carrera("Ingenieria en Sistemas", 5, "Ingeniero en Sistemas");
let curso = new Curso("Programacion I", "ISW101", carrera1);
carrera1.cursos.push(curso);
console.log(curso.carrera.nombre); // Ingenieria en Sistemas