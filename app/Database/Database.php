<?php


declare(strict_types=1);


namespace App\Database;


use Dotenv\Dotenv;
use PDO;
use PDOException;
use RuntimeException;


class Database{
private static ?PDO $instance = null;



private function __construct() {}
private function __clone() {}


/**
 * Retorna a instância única da conexão PDO.
 */
public static function getConnection(): PDO
{
if (self::$instance === null) {
self::initConnection();
}


return self::$instance;
 }



 private static function initConnection(): void
 {
  // Carrega e valida variáveis de ambiente
  // Em produção, idealmente o Dotenv é ignorado e as variáveis vêm direto do servidor (Ex: Docker/Apache/Nginx)
  if (file_exists(__DIR__ . '/../../.env')) {
   $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
   $dotenv->load();
  }


  $required = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'];
  foreach ($required as $variable) {
   if (!isset($_ENV[$variable])) {
    throw new RuntimeException("Configuração do sistema corrompida: '{$variable}' ausente.");
   }
  }


  $dsn = sprintf(
   "mysql:host=%s;dbname=%s;charset=utf8mb4",
   $_ENV['DB_HOST'],
   $_ENV['DB_NAME']
  );


  $options = [
   PDO::ATTR_ERRMODE   => PDO::ERRMODE_EXCEPTION,
   PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
   PDO::ATTR_EMULATE_PREPARES => false,
   // Timeout de 10 segundos para não travar a aplicação se o banco sumir
   PDO::ATTR_TIMEOUT   => 10, 
  ];


  try {
   self::$instance = new PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASSWORD'], $options);
  } catch (PDOException $e) {
   // Segurança: Não jogue o $e inteiro ou o getMessage direto no log sem tratar, pois pode expor a senha.
   error_log(sprintf(
    "[%s] [Erro Banco] Código: %d | Falha na conexão com o banco de dados.",
    date('Y-m-d H:i:s'),
    $e->getCode()
   ));


   throw new RuntimeException(
    'Erro interno de comunicação. Por favor, contate o administrador do sistema.',
    500
   );
  }
 }
} 