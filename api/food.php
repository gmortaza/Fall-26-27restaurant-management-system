<?php
require_once "../config/database.php";
require_once "../models/food.php";
require_once "../helpers/api.php";

$foodModel = new food($conn);
$search = strtolower(trim($_GET['q'] ?? ''));
$category = trim($_GET['category'] ?? '');

$foods = $foodModel->all();

if ($category !== '' && $category !== 'Select a Category') {
    $foods = array_values(array_filter(
        $foods,
        fn($item) => strcasecmp((string) ($item['category'] ?? ''), $category) === 0
    ));
}

if ($search !== '') {
    $foods = array_values(array_filter(
        $foods,
        fn($item) => str_contains(strtolower((string) ($item['name'] ?? '')), $search)
    ));
}

json_response(['ok' => true, 'data' => $foods]);
