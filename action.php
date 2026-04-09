<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обработка формы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Результат обработки</h1>
<a href="index.php">← Назад к формам</a>

<?php
if (isset($_POST['register'])) {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $gender = htmlspecialchars($_POST['gender'] ?? 'не указан');
    
    $errors = [];
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email';
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = 'Пароль должен содержать минимум 6 символов';
    }
    
    if (!empty($errors)) {
        echo '<div class="error">Ошибки:<br>' . implode('<br>', $errors) . '</div>';
    } else {
        echo '<div class="result">';
        echo '<strong>Успешная регистрация!</strong><br>';
        echo "Имя: $name<br>";
        echo "Email: $email<br>";
        echo "Пол: $gender";
        echo '</div>';
    }
}

if (isset($_POST['add']) || isset($_POST['subtract']) || isset($_POST['multiply']) || isset($_POST['divide'])) {
    $num1 = floatval($_POST['num1'] ?? 0);
    $num2 = floatval($_POST['num2'] ?? 0);
    $result = null;
    $operation = '';
    
    if (isset($_POST['add'])) {
        $result = $num1 + $num2;
        $operation = '+';
    } elseif (isset($_POST['subtract'])) {
        $result = $num1 - $num2;
        $operation = '−';
    } elseif (isset($_POST['multiply'])) {
        $result = $num1 * $num2;
        $operation = '×';
    } elseif (isset($_POST['divide'])) {
        if ($num2 == 0) {
            echo '<div class="error">Ошибка: деление на ноль невозможно!</div>';
        } else {
            $result = $num1 / $num2;
            $operation = '÷';
        }
    }
    
    if ($result !== null) {
        echo '<div class="result">';
        echo "Результат: $num1 $operation $num2 = <strong>$result</strong>";
        echo '</div>';
    }
}
?>
</body>
</html>
