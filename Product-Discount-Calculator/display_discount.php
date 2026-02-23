<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Product Discount Calculator</title>
    <link rel="stylesheet" type="text/css" href="main.css" />
</head>
<body>
<div id="content">
    <h1>This page is under construction</h1>
    
    <label>Product Description:</label>
    <span><?php
        $product_description = filter_input(INPUT_POST,'product_description');
        echo htmlspecialchars($product_description); ?></span><br />

    <label>List Price:</label>
    <span><?php
        $list_price = filter_input(INPUT_POST,'list_price');
        $list_price_formatted = '$' . number_format($list_price, 2);
        echo htmlspecialchars($list_price_formatted); ?></span><br />

    <label>Standard Discount:</label>
    <span><?php
        $discount_percent = filter_input(INPUT_POST,'discount_percent');
        $discount_percent_formatted = $discount_percent . '%';
        echo htmlspecialchars($discount_percent_formatted); ?></span><br />

    <label>Discount Amount:</label>
    <span><?php
        // This code prevent calculation errors when the user input include HTML tags
        $discount_percent_clean = floatval(strip_tags($discount_percent)); // Here I removed the HTML Tags, passing only the number
        $list_price_clean = floatval(strip_tags($list_price)); // Same thing over here, but for list price

        $discount_amount = $list_price_clean * ($discount_percent_clean / 100);
        $discount_amount_formatted= '$' . number_format($discount_amount, 2);
        echo $discount_amount_formatted; ?></span><br />

    <label>Discount Price:</label>
    <span><?php
        $discount_price = $list_price - $discount_amount;
        $discount_price_formatted = '$' . number_format($discount_price, 2);
        echo $discount_price_formatted; ?></span><br />

    <p>&nbsp;</p>
</div>
</body>
</html>