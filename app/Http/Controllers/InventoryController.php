<?php
namespace App\\Http\\Controllers;

use Illuminate\\Http\\Request;

class InventoryController
{
    public function index()
    {
        return response()->json([
            'application' => 'Inventory Desk',
            'status' => 'ready',
        ]);
    }

    public function overview()
    {
        return response()->json([
            'total_items' => 12,
            'low_stock' => 3,
        ]);
    }
}
