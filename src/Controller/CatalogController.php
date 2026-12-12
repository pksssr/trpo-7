<?php
declare(strict_types=1);
final class CatalogController
{
    public function index(): void
    {
        $products = [
            ['id' => 101, 'name' => 'Блокнот для заметок', 'price' => 390],
            ['id' => 102, 'name' => 'Набор маркеров', 'price' => 640],
            ['id' => 103, 'name' => 'Практикум по PHP', 'price' => 890],
        ];
        render('catalog', ['products' => $products]);
    }
}
