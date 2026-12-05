<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор оценок</title>
</head>
<body>
    <h1>Калькулятор оценок</h1>

    <form method="get">
        <label for="grade1">Первая оценка:</label>
        <input id="grade1" type="number" name="grade1" min="1" max="5" step="any"
               required>
        <br><br>

        <label for="grade2">Вторая оценка:</label>
        <input id="grade2" type="number" name="grade2" min="1" max="5" step="any"
               required>
        <br><br>

        <label for="grade3">Третья оценка:</label>
        <input id="grade3" type="number" name="grade3" min="1" max="5" step="any"
               required>
        <br><br>

        <button type="submit">Посчитать средний балл</button>
    </form>

    <?php
    if (isset($_GET['grade1']) && isset($_GET['grade2']) && isset($_GET['grade3'])) {
        $grade1 = $_GET['grade1'];
        $grade2 = $_GET['grade2'];
        $grade3 = $_GET['grade3'];

        $average = ($grade1 + $grade2 + $grade3) / 3;

        echo "Средний балл: " . round($average, 2) . "<br>";

        if ($average >= 4.5) {
            echo "Результат: Отлично";
        } elseif ($average >= 3.5) {
            echo "Результат: Хорошо";
        } elseif ($average >= 2.5) {
            echo "Результат: Удовлетворительно";
        } else {
            echo "Результат: Неудовлетворительно";
        }
    }
    ?>
</body>
</html>
