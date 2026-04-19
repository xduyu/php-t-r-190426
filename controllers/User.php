<?php

require 'Database.php';
require 'Validation.php';

class User
{
  private $pdo;
  public function __construct()
  {
    $db = Database::getInstance();
    $this->pdo = $db->getConnection();
  }

  public function registration($username, $email, $password)
  {
    $arrErr = [];
    if (!Validation::validateUsername($username)) {
      $arrErr[] = "Username error";
    }
    if (!Validation::validateEmail($email)) {
      $arrErr[] = "Email error";
    }
    if (!Validation::validatePassword($password)) {
      $arrErr[] = "Password error";
    }
    if (!empty($arrErr)) {
      return ['success' => false, "errors" => $arrErr];
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = $this->pdo->prepare("INSERT INTO Users(username, email, password) VALUES (?,?,?)");
    if ($query->execute([$username, $email, $hashed_password])) {
      return ['success' => true];
    } else {
      return ['success' => false, "errors" => "Registration error"];
    }
  }
  public function login($username, $password) {}
}
