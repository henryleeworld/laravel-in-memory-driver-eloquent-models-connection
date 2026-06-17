<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductsController extends Controller 
{
    /**
     * Display the specified resource.
     */
    public function show() 
    {
        $productName1 = __('Bandai Hobby MG Freedom Gundam (Ver. 2.0)');
        $productName2 = __('Bandai Hobby HG Strike Freedom Gundam');
        $products = Product::whereIn('name', [$productName1, $productName2])->get();
        echo __('List the category and price for Product :product_name_1 and Product :product_name_2:', ['product_name_1' => $productName1, 'product_name_2' => $productName2]) . PHP_EOL;
        foreach ($products as $product) {
            echo __('Product ') . $product->name . __(': ') . __('Category is ') . $product->category  . __('; ') . __('Price is ') . $product->price . __('.') . PHP_EOL;
        }
    }
}
