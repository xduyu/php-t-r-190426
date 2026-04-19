<?php

/**
 * Класс для проверки данных
 * Все методы статические - вызываем без создания объекта
 */
class Validation
{

  // Очистка данных от HTML тегов и лишних пробелов
  public static function clean($data)
  {
    // trim() - убирает пробелы в начале и конце
    // htmlspecialchars() - превращает < > в &lt; &gt; (защита от XSS)
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
  }

  // Проверка email (простая, но работает)
  public static function validateEmail($email)
  {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
  }

  // Проверка имени пользователя (буквы, цифры, _ от 3 до 30 символов)
  public static function validateUsername($username)
  {
    return preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username);
  }

  // Проверка пароля (минимум 8 символа)
  public static function validateLenPassword($password)
  {
    return strlen($password) >= 8;
  }

  public static function validatePassword($password)
  {
    return preg_match('/^(?=.*[a-zа-яё])(?=.*[A-ZА-ЯЁ])(?=.*\d)(?=.*[!@#$%^&*()\-_=+{};:,<.>])[a-zA-Zа-яА-ЯёЁ0-9!@#$%^&*()\-_=+{};:,<.>]{8,}$/u', $password);
  }

  // Проверка суммы (должна быть положительным числом)
  public static function validateAmount($amount)
  {
    return is_numeric($amount) && $amount > 0;
  }
}
