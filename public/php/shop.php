<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интернет-магазин</title>
</head>
<body>
    <h1>Оформление заказа</h1>

    <form method="post">
        <label for="buyer">Имя покупателя:</label>
        <input id="buyer" type="text" name="buyer" required>
        <br><br>

        <label for="product">Название товара:</label>
        <input id="product" type="text" name="product" required>
        <br><br>

        <label for="price">Цена товара (сомони):</label>
        <input id="price" type="number" name="price" min="0" step="any" required>
        <br><br>

        <label for="quantity">Количество:</label>
        <input id="quantity" type="number" name="quantity" min="1" required>
        <br><br>

        <button type="submit">Оформить заказ</button>
    </form>

    <?php
    if (
        isset($_POST['buyer']) &&
        isset($_POST['product']) &&
        isset($_POST['price']) &&
        isset($_POST['quantity'])
    ) {
        $buyer = $_POST['buyer'];
        $product = $_POST['product'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $total = $price * $quantity;

        if ($total > 500) {
            $discount = $total * 0.1;
            $payable = $total - $discount;
            $discountPercent = 10;
        } else {
            $discount = 0;
            $payable = $total;
            $discountPercent = 0;
        }

        echo "<h2>Чек</h2>";
        echo "Покупатель: " . htmlspecialchars($buyer, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Товар: " . htmlspecialchars($product, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Цена: " . $price . " сомони<br>";
        echo "Количество: " . $quantity . "<br>";
        echo "Общая сумма: " . $total . " сомони<br>";
        echo "Скидка: " . $discountPercent . "% (" . $discount . " сомони)<br>";
        echo "К оплате: " . $payable . " сомони";
    }
    ?>
</body>
</html>
