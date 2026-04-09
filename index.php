<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ЛР 10: Формы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Лабораторная работа №10: Формы и валидация</h1>

<form action="action.php" method="POST">
    <h2>Регистрация</h2>
    <label for="name">Имя *</label>
    <input type="text" id="name" name="name" required value="Kalach Egor">
    
    <label for="email">Email *</label>
    <input type="email" id="email" name="email" required value="daradaxpg1@gmail.com">
    
    <label for="password">Пароль *</label>
    <input type="password" id="password" name="password" required minlength="6">
    
    <label for="gender">Пол</label>
    <select id="gender" name="gender">
        <option value="">Выберите пол</option>
        <option value="male">Мужской</option>
        <option value="female">Женский</option>
        <option value="other">Другой</option>
    </select>
    
    <button type="submit" name="register">Зарегистрироваться</button>
</form>

<form action="action.php" method="POST">
    <h2>Калькулятор</h2>
    <div class="calc-grid">
        <input type="number" step="any" name="num1" placeholder="Первое число" required>
        <input type="number" step="any" name="num2" placeholder="Второе число" required>
    </div>
    <div>
        <button type="submit" name="add">+</button>
        <button type="submit" name="subtract">−</button>
        <button type="submit" name="multiply">×</button>
        <button type="submit" name="divide">÷</button>
    </div>
</form>
</body>
</html>
