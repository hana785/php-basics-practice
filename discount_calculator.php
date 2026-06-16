<?php
//課題1: 割引計算プログラム

//要件
$original_price = 5000;//元の価格: 5000円
$discount_rate = 0.20;//割引率: 20%

//割引後の価格の計算
$discount_amount = $original_price * $discount_rate;//割引額の計算
$final_price = $original_price - $discount_amount;//割引後の価格

//結果の表示
echo "元の価格は、" . $original_price . "円です。<br>";
echo ($discount_rate * 100) . " %割引後の価格は、" . $final_price . "円です。";
?>