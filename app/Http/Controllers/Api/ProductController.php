<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function index(){
       
        return Product::with('category:id,name')->get(['id','category_id','name','price','image_url','description']);
    }
}
