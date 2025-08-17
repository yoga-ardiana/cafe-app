<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    //
    public function store(Request $req){
        $data = $req->validate([
            'table_number'=>'nullable|string',
            'items'=>'required|array|min:1',
            'items.*.product_id'=>'required|exists:products,id',
            'items.*.qty'=>'required|integer|min:1'
        ]);

        return DB::transaction(function() use ($req,$data){
            $total = 0;
            $itemsData = [];
            foreach($data['items'] as $i){
                $product = Product::find($i['product_id']);
                $line = $product->price * $i['qty'];
                $total += $line;
                $itemsData[] = ['product_id'=>$product->id,'qty'=>$i['qty'],'price'=>$product->price];
            }

            $order = Order::create([
                'user_id'=>$req->user()->id,
                'table_number'=>$data['table_number'] ?? null,
                'total'=>$total,
                'status'=>'pending'
            ]);

            foreach($itemsData as $it){
                $it['order_id'] = $order->id;
                OrderItem::create($it);
            }

            return response()->json(['id'=>$order->id,'total'=>$order->total,'status'=>$order->status], 201);
        });
    }

    public function show(Order $order){
        $order->load('items.product:id,name,price');
        return $order;
    }
}
