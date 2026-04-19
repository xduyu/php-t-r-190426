<?php

/**
 * Класс для подключения к базе данных
 * Используем паттерн Singleton - только одно подключение
 */
class Database
{
  // Храним единственный экземпляр класса
  private static $instance = null;
  // Храним подключение PDO
  private $pdo;
  // Приватный конструктор - нельзя создать через new Database()
  private function __construct()
  {
    // Загружаем настройки из файла
    //__DIR__ - это константа, которая возвращает полный путь к папке, где находится текущий файл.
    $config = require __DIR__ . '/../config/database.php';
    // Строка подключения: какой тип БД, хост, имя БД, кодировка
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    // Создаем подключение
    $this->pdo = new PDO($dsn, $config['username'], $config['password']);
    // Настройка: при ошибках выбрасывать исключения
    $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Результаты запросов получаем в виде ассоциативного массива
    $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  }
  // Получить экземпляр класса (единственный)
  public static function getInstance()
  {
    if (self::$instance === null) {
      self::$instance = new Database();
    }
    return self::$instance;
  }
  // Получить объект PDO для запросов
  public function getConnection()
  {
    return $this->pdo;
  }
}
