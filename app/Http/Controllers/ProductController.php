<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        
        //Фильтрация по категориям
        if($request->has('category') && $request->category != ''){
            $query->where('category_id', $request->category);
        }

        //Сортировка
        if ($request->has('sort')){
            if($request->sort == 'price_asc'){
                $query->orderBy('price', 'asc');
            }
            elseif($request->sort == 'price_desc'){
                $query->orderBy('price', 'desc');
            }
        }

        $products = $query->get();
        $categories = Category::all();

        return view('index',compact('products', 'categories'));
    }
    
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}
