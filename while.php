<?php
echo "Выберите задачу:\n";
echo "1. Вычисление факториала числа\n";
echo "2. Поиск простых чисел от 1 до 100\n";
echo "3. Таблица умножения от 1 до 10\n";
echo "Введите номер задания (1-3): ";
$choice = trim(fgets(STDIN));

switch ($choice) {
    case '1':
        // Задача 1: Вычисление факториала
        echo "Введите число для вычисления факториала: ";
        $number = trim(fgets(STDIN));

        if (!is_numeric($number) || $number < 0) {
            echo "Пожалуйста, введите неотрицательное число.\n";
            break;
        }

        $factorial = 1;
        $i = 1;

        while ($i <= $number) {
            $factorial *= $i;
            $i++;
        }

        echo "Факториал числа {$number} равен {$factorial}\n";
        break;

    case '2':
        // Задача 2: Простые числа от 1 до 100
        echo "Простые числа от 1 до 100:\n";

        for ($num = 2; $num <= 100; $num++) {
            $isPrime = true;
            for ($div = 2; $div <= sqrt($num); $div++) {
                if ($num % $div == 0) {
                    $isPrime = false;
                    break;
                }
            }
            if ($isPrime) {
                echo "$num ";
            }
        }
        echo "\n";
        break;

    case '3':
        // Задача 3: Таблица умножения от 1 до 10
        echo "Таблица умножения от 1 до 10:\n";

        for ($i = 1; $i <= 10; $i++) {
            for ($j = 1; $j <= 10; $j++) {
                echo "{$i} * {$j} = " . ($i * $j) . "\t";
            }
            echo "\n";
        }
        break;

    default:
        echo "Некорректный выбор.\n";
}
?>