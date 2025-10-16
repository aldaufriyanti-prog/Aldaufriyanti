<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Produk;

class CartController extends Controller
{
    public function add(Request $r)
    {
        $product = Produk::findOrFail($r->product_id);

        $cart = session('cart', ['items'=>[],'total_items'=>0,'total_price'=>0]);

        // jika sudah ada item, increment qty
        $foundKey = null;
        foreach($cart['items'] as $k => $it){
            if($it['id'] == $product->id){ $foundKey = $k; break; }
        }

        if($foundKey !== null){
            $cart['items'][$foundKey]['qty'] += 1;
        } else {
            $cart['items'][] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1
            ];
        }

        // recalc totals
        $totalItems = 0; $totalPrice = 0;
        foreach($cart['items'] as $it){ $totalItems += $it['qty']; $totalPrice += $it['qty'] * $it['price']; }
        $cart['total_items'] = $totalItems;
        $cart['total_price'] = $totalPrice;

        session(['cart' => $cart]);
        return back();
    }

    public function remove(Request $r)
    {
        $cart = session('cart', ['items'=>[],'total_items'=>0,'total_price'=>0]);
        $productId = $r->product_id;
        $cart['items'] = array_values(array_filter($cart['items'], function($it) use($productId){ return $it['id'] != $productId; }));

        $totalItems = 0; $totalPrice = 0;
        foreach($cart['items'] as $it){ $totalItems += $it['qty']; $totalPrice += $it['qty'] * $it['price']; }
        $cart['total_items'] = $totalItems;
        $cart['total_price'] = $totalPrice;
        session(['cart' => $cart]);

        return back();
    }

    public function checkout()
    {
        // implementasikan sesuai kebutuhan (simpan transaksi, clear cart, dsb.)
        session()->forget('cart');
        return redirect()->route('dashboard')->with('success','Transaksi berhasil');
}
}