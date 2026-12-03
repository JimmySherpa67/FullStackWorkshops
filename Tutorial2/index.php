<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php 
    require 'functions.php'; 
    ?>
    <h2>Exercise 1</h2>
    <?php 
    $categories = ["Laptops", "Phones", "Accessories", "Audio"]; 
    ?>
    <ol>
        <?php 
        foreach ($categories as $c): ?>
            <li><?= $c ?></li>
        <?php 
        endforeach; 
        ?>
    </ol>

    <h2>Exercise 2</h2>
    <?php
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];
    ?>
    <p>Product name: <?= $product["name"] ?></p>
    <p>Product price: <?= $product["price"] ?></p>
    <p>Product Stock: <?= $product["stock"] ?></p>

    <h2>Exercise 3</h2>
    <?php
        $products = [
            ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
            ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
            ["id" => 103, "name" => "Gaming Laptop", "category" => "Laptops", "price" => 95000, "stock" => 5],
            ["id" => 104, "name" => "Smartphone X", "category" => "Phones", "price" => 45000, "stock" => 8],
            ["id" => 105, "name" => "Bluetooth Headphones", "category" => "Audio", "price" => 3200, "stock" => 15]
        ];
    ?>
    <ul>
        <?php foreach ($products as $p): ?>
            <li>
                <?= $p["name"] ?><br>
                Category: <?= $p["category"] ?><br>
                Price: <?= $p["price"] ?><br>
                Stock: <?= $p["stock"] ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 4</h2>
    <?php
        $expensiveProducts = array_filter(
            $products,
            fn($p) => $p["price"] > 500
        );
    ?>
    <ul>
        <?php foreach ($expensiveProducts as $p): ?>
            <li>
                <?= $p["name"] ?><br>
                Category: <?= $p["category"] ?><br>
                Price: <?= $p["price"] ?><br>
                Stock: <?= $p["stock"] ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 5</h2>
    <?php
        $allnames = array_map(
            fn($p) => $p["name"],
            $products
        );
    ?>
    <ul>
        <?php foreach ($allnames as $name): ?>
            <li><?= $name ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 6</h2>
    <?php
        $totalstock = array_reduce(
            $products,
            fn($sum, $product) => $sum + ($product["price"] * $product["stock"]),
            0
        );
    ?>
    <p>Total Stock Value: <?= formatPrice($totalstock) ?></p>

    <h2>Exercise 8</h2>
    <?php $reversed = array_reverse($products); ?>
    <ul>
        <?php foreach ($reversed as $p): ?>
            <li>
                <?= $p["name"] ?><br>
                Category: <?= $p["category"] ?><br>
                Price: <?= $p["price"] ?><br>
                Stock: <?= $p["stock"] ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 9</h2>
    <ul>
        <?php foreach ($products as $p): ?>
            <li>
                <?= $p["name"] ?><br>
                Category: <?= $p["category"] ?><br>
                Price: <?= formatPrice($p["price"]) ?><br>
                Stock: <?= $p["stock"] ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 10</h2>
    <?php $affordableProducts = getProductsUnderPrice($products, 1000); ?>
    <ul>
        <?php foreach ($affordableProducts as $p): ?>
            <li>
                <?= $p["name"] ?><br>
                Category: <?= $p["category"] ?><br>
                Price: <?= formatPrice($p["price"]) ?><br>
                Stock: <?= $p["stock"] ?>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>
