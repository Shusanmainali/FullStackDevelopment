<?php
//Exercise 9
			function formPrice($price){
						return " Rs ". $price;
					}

					echo "Price". formPrice(850);

					//Exercise 10
					function getProductsUnderPrice($products, $maxPrice) {

						    return array_filter($products, function($item) use ($maxPrice) {
						        return $item["price"] <= $maxPrice;
						    });

						}

						$product = [
		    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
		    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
		    ["id" => 103, "name" => "Bluetooth Headphones", "category" => "Accessories", "price" => 120, "stock" => 12],
		    ["id" => 104, "name" => "Gaming Mouse", "category" => "Accessories", "price" => 1800, "stock" => 20],
		    ["id" => 105, "name" => "Keyboard", "category" => "Accessories", "price" => 100, "stock" => 230]
		];
			
			$filteredProducts = getProductsUnderPrice($product, 1000);

			echo "<h2>Products Under Rs. 1000</h2>";

			foreach ($filteredProducts as $item) {
			    echo "Product Name: " . $item["name"] . "<br>";
			    echo "Category: " . $item["category"] . "<br>";
			    echo "Price: Rs. " . $item["price"] . "<br>";
			    echo "Stock: " . $item["stock"] . "<br>";
			}
?>