<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(){ return Product::all(); }
    public function store(Request $r){ return Product::create($r->all()); }
}
