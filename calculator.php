<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор</title>
</head>

<body>
    <div class="calculator">
        <h1>Калькулятор</h1>

        <form method="POST" action="calculator.php">
            <div class="form-group">
                <label for="number1">Первое число:</label>
                <input type="number" step="any" id="number1" name="number1"
                    value="<?php
                            if (isset($_REQUEST['number1'])) {
                                echo htmlspecialchars($_REQUEST['number1']);
                            }
                            ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="number2">Второе число:</label>
                <input type="number" step="any" id="number2" name="number2"
                    value="<?php
                            if (isset($_REQUEST['number2'])) {
                                echo htmlspecialchars($_REQUEST['number2']);
                            }
                            ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="operation">Операция:</label>
                <select id="operation" name="operation" required>
                    <option value="+" <?php
                                        if (isset($_REQUEST['operation']) && $_REQUEST['operation'] == '+') echo 'selected';
                                        ?>>Сложение (+)</option>
                    <option value="-" <?php
                                        if (isset($_REQUEST['operation']) && $_REQUEST['operation'] == '-') echo 'selected';
                                        ?>>Вычитание (-)</option>
                    <option value="*" <?php
                                        if (isset($_REQUEST['operation']) && $_REQUEST['operation'] == '*') echo 'selected';
                                        ?>>Умножение (*)</option>
                    <option value="/" <?php
                                        if (isset($_REQUEST['operation']) && $_REQUEST['operation'] == '/') echo 'selected';
                                        ?>>Деление (/)</option>
                </select>
            </div>

            <button type="submit">Посчитать</button>
        </form>

        <?php
        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' ||
            (isset($_GET['number1']) && isset($_GET['number2']) && isset($_GET['operation']))
        ) {

            $number1 = isset($_REQUEST['number1']) ? floatval($_REQUEST['number1']) : 0;
            $number2 = isset($_REQUEST['number2']) ? floatval($_REQUEST['number2']) : 0;
            $operation = $_REQUEST['operation'] ?? '';

            $result = null;
            $error = null;

            if (!empty($operation)) {
                switch ($operation) {
                    case '+':
                        $result = $number1 + $number2;
                        break;
                    case '-':
                        $result = $number1 - $number2;
                        break;
                    case '*':
                        $result = $number1 * $number2;
                        break;
                    case '/':
                        if ($number2 == 0) {
                            $error = "Ошибка: деление на ноль";
                        } else {
                            $result = $number1 / $number2;
                        }
                        break;
                    default:
                        $error = "Неизвестная операция";
                        break;
                }

                if ($error) {
                    echo '<div class="result error">' . $error . '</div>';
                } else {
                    echo '<div class="result success">';
                    echo 'Результат: ' . htmlspecialchars($number1) . ' ' . htmlspecialchars($operation) . ' ' . htmlspecialchars($number2) . ' = ' . $result;
                    echo '</div>';
                }
            }
        }
        ?>
    </div>
</body>
</html>