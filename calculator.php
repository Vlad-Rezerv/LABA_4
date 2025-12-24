<?php
// Назва файлу для історії
$historyFile = "calculator_history.txt";

// Перевірка існування файлу. Якщо його немає, створити
if (!file_exists($historyFile)) {
    $file = fopen($historyFile, "w"); // Створення файлу
    fclose($file); // Закриття файлу
}

// Відкриття файлу для читання та запису
$history = [];
$file = fopen($historyFile, "r+");
if ($file) {
    // Зчитування існуючої історії
    while (($line = fgets($file)) !== false) {
        $history[] = trim($line);
    }
} else {
    echo "Не вдалося відкрити файл для читання/запису";
    exit;
}

// Ініціалізація змінних
$result = '';
$error = '';

// Перевірка форми
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];

    // Перевірка вводу
    if (is_numeric($num1) && is_numeric($num2)) {
        switch ($operation) {
            case '+':
                $result = $num1 + $num2;
                break;
            case '-':
                $result = $num1 - $num2;
                break;
            case '*':
                $result = $num1 * $num2;
                break;
            case '/':
                if ($num2 != 0) {
                    $result = $num1 / $num2;
                } else {
                    $error = "Ділення на нуль неможливе!";
                }
                break;
            default:
                $error = "Невірна операція!";
                break;
        }

        if ($result !== '' && $error === '') {
            // Формування рядка для запису в історію
            $historyLine = "$num1 $operation $num2 = $result";
            $history[] = $historyLine;

            // Запис нового рядка в файл
            fwrite($file, $historyLine . PHP_EOL);
        }
    } else {
        $error = "Введіть коректні числа!";
    }
}

// Закриття файлу
fclose($file);
?>
