<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 4</title>
</head>
<body>
    <h1>Калькулятор</h1>
    <?php
    // Підключення файлу з логікою калькулятора
    include 'calculator.php';
    ?>

    <!-- Форма для вводу даних -->
    <form method="post">
        <input type="text" name="num1" placeholder="Число 1" required>
        <select name="operation">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="text" name="num2" placeholder="Число 2" required>
        <button type="submit">Обчислити</button>
    </form>

    <!-- Виведення результату -->
    <?php if ($result !== ''): ?>
        <h2>Результат: <?= $result ?></h2>
    <?php endif; ?>

    <!-- Виведення помилки -->
    <?php if ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>

    <!-- Виведення історії -->
    <h2>Історія обчислень:</h2>
    <?php if (!empty($history)): ?>
        <ul>
            <?php foreach ($history as $line): ?>
                <li><?= htmlspecialchars($line) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Історія порожня.</p>
    <?php endif; ?>

</body>
</html>