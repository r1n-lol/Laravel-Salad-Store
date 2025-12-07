<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        //Получаем корзину из сессии
        $cart = session()->get('cart',[]);

        //Получаем товары из корзины
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get();

        //Считаем общую сумму 
        $total = 0;
        foreach($products as $product){
            $total += $product->price * $cart[$product->id];
        }
        return view('cart.cart', compact('cart', 'products', 'total'));

    }

    public function add($id)
    {
        $cart = session()->get('cart', []);

        //Добавляем товар в корзину
        if (isset($cart[$id])){
            $cart[$id]++;
        }else{
            $cart[$id] = 1;
        }

        session()->put('cart', $cart);

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if ($request->quantity > 0){
            $cart[$id] = $request->quantity;
        }else{
            unset($cart[$id]);
        }
        
        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function delete($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])){
            
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }
}
