<?php

function formatPrice($price) {
    return "Rs. " . number_format($price, 2);
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter(
        $products,
        fn($product) => $product["price"] < $maxPrice
    );
}
