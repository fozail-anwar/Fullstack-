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

    // Indexed Array

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    echo "<h2>Product Categories</h2>";

    foreach ($categories as $category) {
        echo "<p>$category</p>";
    }


    // Associative Array

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "<h2>Product Details</h2>";

    echo "<p>Product Name: " . $product["name"] . "</p>";
    echo "<p>Price: Rs. " . $product["price"] . "</p>";
    echo "<p>Stock: " . $product["stock"] . "</p>";


    // Multi-dimensional Array

    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Keyboard", "category"=>"Accessories", "price"=>1200, "stock"=>8],
        ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1800, "stock"=>5],
        ["id"=>105, "name"=>"Laptop Stand", "category"=>"Accessories", "price"=>700, "stock"=>15]
    ];


    // Product List

    echo "<h2>Product List</h2>";

    foreach ($products as $item) {
        echo "<p>";
        echo "Name: " . $item["name"] . "<br>";
        echo "Category: " . $item["category"] . "<br>";
        echo "Price: Rs. " . $item["price"] . "<br>";
        echo "Stock: " . $item["stock"];
        echo "</p>";
    }


    // array_filter() - Products Above 500

    echo "<h2>Products Above Rs. 500</h2>";

    $expensiveProducts = array_filter($products, function($item) {
        return $item["price"] > 500;
    });

    foreach ($expensiveProducts as $item) {
        echo "<p>" . $item["name"] . " - Rs. " . $item["price"] . "</p>";
    }


    // array_filter() - Low Stock Products

    echo "<h2>Products With Stock Below 10</h2>";

    $lowStockProducts = array_filter($products, function($item) {
        return $item["stock"] < 10;
    });

    foreach ($lowStockProducts as $item) {
        echo "<p>" . $item["name"] . " - Stock: " . $item["stock"] . "</p>";
    }


    // array_map() - Product Names

    echo "<h2>Product Names</h2>";

    $productNames = array_map(function($item) {
        return $item["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo "<p>$name</p>";
    }


    // array_map() - Product Display Strings

    echo "<h2>Product Display Strings</h2>";

    $productDisplay = array_map(function($item) {
        return $item["name"] . " - Rs. " . $item["price"];
    }, $products);

    foreach ($productDisplay as $display) {
        echo "<p>$display</p>";
    }


    // array_reduce() - Total Stock Value

    echo "<h2>Total Stock Value</h2>";

    $totalValue = array_reduce($products, function($total, $item) {
        return $total + ($item["price"] * $item["stock"]);
    }, 0);

    echo "<p>Rs. $totalValue</p>";


    // array_reduce() - Count Products In Stock

    echo "<h2>Products In Stock</h2>";

    $productCount = array_reduce($products, function($count, $item) {
        if ($item["stock"] > 0) {
            $count++;
        }
        return $count;
    }, 0);

    echo "<p>$productCount products have stock available.</p>";


    // array_reverse()

    echo "<h2>Reversed Catalogue</h2>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $item) {
        echo "<p>" . $item["name"] . "</p>";
    }


    // Function

    function formatPrice($price)
    {
        return "Rs. " . $price;
    }

    echo "<h2>Formatted Prices</h2>";

    foreach ($products as $item) {
        echo "<p>" . $item["name"] . " - " . formatPrice($item["price"]) . "</p>";
    }


    // Function With Parameters

    function getProductsUnderPrice($products, $maxPrice)
    {
        $result = [];

        foreach ($products as $item) {
            if ($item["price"] <= $maxPrice) {
                $result[] = $item;
            }
        }

        return $result;
    }

    echo "<h2>Products Under Rs. 1000</h2>";

    $cheapProducts = getProductsUnderPrice($products, 1000);

    foreach ($cheapProducts as $item) {
        echo "<p>" . $item["name"] . " - " . formatPrice($item["price"]) . "</p>";
    }

    ?>

</body>
</html>