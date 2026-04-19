<?php
require '../controllers/User.php';
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  $user = new User();
  $result = $user->registration(Validation::clean($name), Validation::clean($email), $password);
  if ($result) {
    $success = "Registraion is success";
  } else {
    $error = $result["errors"][0];
  }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <title>Регистрация</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-header bg-primary text-white text-center">
            <h3> Регистрация</h3>
          </div>
          <div class="card-body">
            <!-- Показываем ошибку, если есть -->
            <?php if ($error): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <!-- Показываем успех, если есть -->
            <?php if ($success): ?>
              <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <!-- Форма регистрации -->
            <form method="POST">
              <div class="mb-3">
                <label>Имя пользователя</label>
                <input type="text" name="username" class="form-control" required>
                <small class="text-muted">Только буквы, цифры и _ (3-30 символов)</small>
              </div>

              <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>

              <div class="mb-3">
                <label>Пароль</label>
                <input type="password" name="password" class="form-control" required>
                <small class="text-muted">Минимум 4 символа</small>
              </div>

              <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
            </form>

            <div class="text-center mt-3">
              <a href="login.php">Уже есть аккаунт? Войти</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>