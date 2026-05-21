<?php

namespace App\Data;

class ErpData
{
    // DATA PRODUCT
    public static function getProducts()
    {
        return [
            [
                'id' => 1,
                'name' => 'Laptop',
                'category' => 'electronic',
                'price' => 12000000,
                'stock' => 10
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'category' => 'electronic',
                'price' => 150000,
                'stock' => 40
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'category' => 'electronic',
                'price' => 350000,
                'stock' => 15
            ],
            [
                'id' => 4,
                'name' => 'Office Chair',
                'category' => 'furniture',
                'price' => 850000,
                'stock' => 25
            ]
        ];
    }

    // DATA CUSTOMER
    public static function getCustomers()
    {
        return [
            [
                'id' => 1,
                'name' => 'Andi',
                'city' => 'denpasar'
            ],
            [
                'id' => 2,
                'name' => 'Sinta',
                'city' => 'bandung'
            ],
            [
                'id' => 3,
                'name' => 'Budi',
                'city' => 'denpasar'
            ]
        ];
    }

    // DATA TRANSACTION
    public static function getTransactions()
    {
        return [
            [
                'id' => 1,
                'customer' => 'Andi',
                'total' => 500000
            ],
            [
                'id' => 2,
                'customer' => 'Sinta',
                'total' => 750000
            ],
            [
                'id' => 3,
                'customer' => 'Budi',
                'total' => 250000
            ]
        ];
    }
}