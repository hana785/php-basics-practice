<?php
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_rate = 0.1;

//商品名を表示
echo "商品名:" . $product_name . "<br>";

//単価を表示
echo "単価:" . number_format($price) . "円<br>";

//数量を表示
echo "数量:" . $quantity . "個<br>";

//小計を計算
$subtotal = $price * $quantity;
echo "小計:" . number_format($subtotal) . "円<br>";

//消費税額を計算
$tax_amount = $subtotal * $tax_rate;
echo "消費税(10%):" . number_format($tax_amount) . "円<br>";

//合計金額を計算
$total = $subtotal + $tax_amount;
echo "<strong>合計金額:" . number_format($total) . "円</strong><br>";