<?php
// Función auxiliar para sanitizar entradas de texto
function limpiarDatos($datos) {
    $datos = trim($datos);
    $datos = stripslashes($datos);
    $datos = htmlspecialchars($datos);
    return $datos;
}

// 1. CLASE DE CONEXIÓN A LA BASE DE DATOS
class ConexionDB {
    private $host = "localhost";
    private $dbname = "veterinaria_db";
    private $username = "root";
    private $password = "";
    protected $pdo;

    public function __construct() {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=utf8";
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error de conexión a la Base de Datos: " . $e->getMessage());
        }
    }

    public function obtenerPdo() {
        return $this->pdo;
    }
}

// 2. CLASE MASCOTA (Atributos y Encapsulamiento)
class Mascota {
    private $nombre;
    private $especie;
    private $raza;
    private $edad;
    private $peso;
    private $color_senas;
    private $responsable;
    private $telefono;

    public function __construct($nombre, $especie, $raza, $edad, $peso, $color_senas, $responsable, $telefono) {
        $this->nombre = $nombre;
        $this->especie = $especie;
        $this->raza = $raza;
        $this->edad = $edad;
        $this->peso = $peso;
        $this->color_senas = $color_senas;
        $this->responsable = $responsable;
        $this->telefono = $telefono;
    }

    public function getNombre() { return $this->nombre; }
    public function getEspecie() { return $this->especie; }
    public function getRaza() { return $this->raza; }
    public function getEdad() { return $this->edad; }
    public function getPeso() { return $this->peso; }
    public function getColorSenas() { return $this->color_senas; }
    public function getResponsable() { return $this->responsable; }
    public function getTelefono() { return $this->telefono; }
}

// 3. CLASE PARA GESTIONAR OPERACIONES EN LA BASE DE DATOS
class GuardarMascota extends ConexionDB {

    // Registrar nueva mascota
    public function registrar(Mascota $mascota) {
        try {
            $sql = "INSERT INTO mascotas (nombre, especie, raza, edad, peso, color_senas, responsable, telefono) 
                    VALUES (:nombre, :especie, :raza, :edad, :peso, :color_senas, :responsable, :telefono)";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nombre'      => $mascota->getNombre(),
                ':especie'     => $mascota->getEspecie(),
                ':raza'        => $mascota->getRaza(),
                ':edad'        => $mascota->getEdad(),
                ':peso'        => $mascota->getPeso(),
                ':color_senas' => $mascota->getColorSenas(),
                ':responsable' => $mascota->getResponsable(),
                ':telefono'    => $mascota->getTelefono()
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error al guardar en la base de datos: " . $e->getMessage());
        }
    }

    // Buscar mascota por ID o Nombre
    public function buscar($criterio) {
        try {
            $sql = "SELECT * FROM mascotas WHERE id = :criterio_id OR nombre LIKE :criterio_nombre LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':criterio_id'     => is_numeric($criterio) ? $criterio : 0,
                ':criterio_nombre' => "%" . $criterio . "%"
            ]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error al buscar la mascota: " . $e->getMessage());
        }
    }

    // Actualizar datos de mascota existente
    public function actualizar($id, Mascota $mascota) {
        try {
            $sql = "UPDATE mascotas SET 
                    nombre = :nombre, especie = :especie, raza = :raza, edad = :edad, 
                    peso = :peso, color_senas = :color_senas, responsable = :responsable, telefono = :telefono 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nombre'      => $mascota->getNombre(),
                ':especie'     => $mascota->getEspecie(),
                ':raza'        => $mascota->getRaza(),
                ':edad'        => $mascota->getEdad(),
                ':peso'        => $mascota->getPeso(),
                ':color_senas' => $mascota->getColorSenas(),
                ':responsable' => $mascota->getResponsable(),
                ':telefono'    => $mascota->getTelefono(),
                ':id'          => $id
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error al actualizar la mascota: " . $e->getMessage());
        }
    }

    // Eliminar mascota por ID
    public function eliminar($id) {
        try {
            $sql = "DELETE FROM mascotas WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            throw new Exception("Error al eliminar la mascota: " . $e->getMessage());
        }
    }

    // Obtener todas las mascotas registradas
    public function obtenerTodas() {
        try {
            $sql = "SELECT * FROM mascotas ORDER BY id ASC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>