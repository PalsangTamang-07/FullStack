<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <?php
    require_once "function.php";
    ?>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
     <h2>Exercise 1</h2>
    <?php
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];
        foreach ($categories as $i) {
            echo $i ."<br>";
        }
    ?>
    <br>

    <h2>Exercise 2</h2>
    <?php
        $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
        ];
        foreach ($product as $key => $value) {
            echo "$key : $value" ."<br>";
        }
    ?>
    <br>

    <h2>Exercise 3 & 4</h2>
    <?php
    $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>9],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"USB-C Monitor", "category"=>"Accessories", "price"=>900, "stock"=>8],
    ["id"=>104, "name"=>"USB-C Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>15],
    ["id"=>105, "name"=>"USB-C Speaker", "category"=>"Accessories", "price"=>1500, "stock"=>30],
    ];
    foreach ($products as $product){
        echo"<br>" . "id:" .$product["id"]."<br>";

        echo "name:" .$product["name"]."<br>";
        echo "category:" .$product["category"]."<br>";
        echo "price:".$product["price"]."<br>";
        echo "stock:".$product["stock"]."<br>";

    
    }
?>
<br>

<h2>Exercise 5</h2>
<?php
     $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"USB-C Monitor", "category"=>"Accessories", "price"=>900, "stock"=>17],
    ["id"=>104, "name"=>"USB-C Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>15],
    ["id"=>105, "name"=>"USB-C Speaker", "category"=>"Accessories", "price"=>1500, "stock"=>30],
    ];
    $names = array_map(
        fn($product) => $product["name"],
        $products
    );

    foreach ($names as $name) {
        echo $name . "<br>";
    }
    ?>

    
<br>
<h2>Exercise 6</h2>
<?php
      $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>9],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"USB-C Monitor", "category"=>"Accessories", "price"=>900, "stock"=>8],
    ["id"=>104, "name"=>"USB-C Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>15],
    ["id"=>105, "name"=>"USB-C Speaker", "category"=>"Accessories", "price"=>1500, "stock"=>30],
    ];
    $total = array_reduce(
        $products,
        fn($accumulator, $product) =>
            $accumulator + ($product["price"] * $product["stock"]),
        0
    );
    echo "Total value of stock: Rs. " . $total;
    ?>


<br>
<h2>Exercise 7</h2>
<?php
      $products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>9],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"USB-C Monitor", "category"=>"Accessories", "price"=>900, "stock"=>8],
    ["id"=>104, "name"=>"USB-C Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>15],
    ["id"=>105, "name"=>"USB-C Speaker", "category"=>"Accessories", "price"=>1500, "stock"=>30],
    ];
    $reversedProducts = array_reverse($products);

    echo "<h3>Reversed Product Catalogue</h3>";

    foreach ($reversedProducts as $product) {
        echo "ID: " . $product["id"] . "<br>";
        echo "Name: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br><br>";
    }
    ?>


<br>
<h2>Exercise 8 </h2>
<?php
$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>9],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"USB-C Monitor", "category"=>"Accessories", "price"=>900, "stock"=>8],
    ["id"=>104, "name"=>"USB-C Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>15],
    ["id"=>105, "name"=>"USB-C Speaker", "category"=>"Accessories", "price"=>1500, "stock"=>30],
    ];
    foreach ($products as $product) {
        echo $product["name"] . " : ";
        echo formatPrice($product["price"]) . "<br>";
    }
    ?>


<br>
<h2>Exercise 9</h2>

<?php
$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>9],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"USB-C Monitor", "category"=>"Accessories", "price"=>900, "stock"=>8],
    ["id"=>104, "name"=>"USB-C Keyboard", "category"=>"Accessories", "price"=>1000, "stock"=>15],
    ["id"=>105, "name"=>"USB-C Speaker", "category"=>"Accessories", "price"=>1500, "stock"=>30],
    ];

    $cheapProducts = getProductsUnderPrice($products, 1000);

    foreach ($cheapProducts as $product) {
        echo $product["name"] . " - ";
        echo formatPrice($product["price"]) . "<br>";
    }
    ?>




   

</body>
</html>