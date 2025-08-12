

<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();
class Database {

    private $hostname;
    private $database;
    private $username;
    private $password;
    private $charset = "utf8";

    public function __construct()
    {
        $this->hostname = $_ENV['DB_HOST'];
        $this->database = $_ENV['DB_NAME'];
        $this->username = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASS'];
    }

    function conectar()

    {

        try {



            $conexion = "mysql:host=" . $this->hostname . ";dbname=" . $this->database . ";charset=" . $this->charset;

            $options = [

                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_EMULATE_PREPARES => false,

            ];



            $pdo = new PDO($conexion, $this->username, $this->password, $options);

            

            return $pdo;

        } catch (PDOException $e) {

            echo 'Error conexion: ' . $e->getMessage();

            exit;

        }

    }

}

?>

