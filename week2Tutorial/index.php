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
    	//Exercise 1
        $categories = ["Laptops", "phones", "Accessories","Audio"];
        foreach ($categories as  $value) {
        	echo "$value <br>";
        }


        //Exercise 2
        $productex2 =[
        	"name" => "wireless Mouse",
        	"price" => 850,
        	"Stock" => 12
        ];
        echo "productex2 name:- ". $productex2["name"]. "<br>";
        echo "productex2 Price :- ". $productex2["price"]. "<br>";
        echo "productex2 stock :- ". $productex2["Stock"]. "<br>";
        echo "<br>";

        //Exercise 3
        $product = [
		    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
		    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
		    ["id" => 103, "name" => "Bluetooth Headphones", "category" => "Accessories", "price" => 120, "stock" => 12],
		    ["id" => 104, "name" => "Gaming Mouse", "category" => "Accessories", "price" => 1800, "stock" => 20],
		    ["id" => 105, "name" => "Keyboard", "category" => "Accessories", "price" => 100, "stock" => 230]
		];

		foreach ($product as $productItem) {
		    echo "Product Name: " . $productItem["name"] . "<br>";
		    echo "Category: " . $productItem["category"] . "<br>";
		    echo "Price: " . $productItem["price"] . "<br>";
		    echo "Stock: " . $productItem["stock"] . "<br>";
		    echo "<br>";
		}

		//Exercise 4
		$filteredProducts = array_filter($product, function($item) {
    		return $item["price"] > 500;
		});
		echo "greater than 5000";
		foreach ($filteredProducts as $item) {
			  echo "Product Name: " . $item["name"] . "<br>";
		    echo "Category: " . $item["category"] . "<br>";
		    echo "Price: " . $item["price"] . "<br>";
		    echo "Stock: " . $item["stock"] . "<br>";
		    echo "<br>";
		}

		//Exercise 5
		$productNames = array_map(function($item) {
		    return $item["name"];
		}, $product);

		foreach ($productNames as $name) {
		    echo $name . "<br>";
		}
		//Exercise 6

		$totalValue = array_reduce($product, function($accumulator, $item) {
		    return $accumulator + ($item["price"] * $item["stock"]);
		}, 0);
		echo "Stock Value: Rs. " . $totalValue;

		//Exercise 8
		$reversedProducts = array_reverse($product);

		echo "Reversed";

		foreach ($reversedProducts as $item) {
		    echo "Product Name: " . $item["name"] . "<br>";
		    echo "Category: " . $item["category"] . "<br>";
		    echo "Price: " . $item["price"] . "<br>";
		    echo "Stock: " . $item["stock"] . "<br>";
		}

    ?>
</body>
</html>
