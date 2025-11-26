<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\Product\Product;
use Illuminate\Http\Request;
use App\Models\Product\Cart;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use App\Models\Product\Order;
use Illuminate\Support\Facades\Log;
use App\Models\Product\Booking;
use Carbon\Carbon;

class ProductController extends Controller
{
    //
    public function singleProduct($id){
        $product = Product::find($id);

        $relatedProducts = Product :: where('type',$product->type)->where('id','!=',$id)->take(4)->orderBy('id','desc')->get();

        //checking   for products in cart
        $userId = Auth::id();
        $checkingInCart = $userId
            ? Cart::where('pro_id', $id)->where('user_id', $userId)->count()
            : 0;
        return view('products.productsingle',compact('product','relatedProducts','checkingInCart'));
    }
    public function addCart(Request $request,$id){
        $userId = Auth::id();
        if (!$userId) {
            return Redirect::route('login')->with('error', 'Please log in to add products to your cart.');
        }
        $add = Cart::create([
            'pro_id' => $request->pro_id,
            'name' => $request->pro_name,
            'price' => $request->pro_price,
            'image' => $request->pro_image,
            'user_id' => $userId
        ]);
        return Redirect::route('product.single', $id)->with(['success'=> "product added to cart"]);
    }
    
    public function cart(){
        $userId = Auth::id();
        if (!$userId) {
            return Redirect::route('login')->with('error', 'Please log in to view your cart.');
        }

        $cartProducts = Cart :: where('user_id',$userId)->orderBy('id','desc')->get();
        $totalPrice = Cart::where('user_id',$userId)->sum('price');
        return view('products.cart', compact('cartProducts','totalPrice'));
    }
    
    public function deleteProductCart($id){
        $userId = Auth::id();
        if (!$userId) {
            return Redirect::route('login')->with('error', 'Please log in to manage your cart.');
        }

        $deleteProductCart = Cart :: where('pro_id',$id)->where('user_id',$userId);
        $deleteProductCart->delete();
        if($deleteProductCart){
            return Redirect::route('cart')->with(['delete'=> "product removed from Cart"]);
        }
    }
    
    public function prepareCheckout(Request $request){
        if (!Auth::check()) {
            return Redirect::route('login')->with('error', 'Please log in before checking out.');
        }
        $value = $request->price;
        $price = Session::put('price',$value);
        $newPrice = Session::get($price);
        if($newPrice>0){
            return Redirect::route('checkout');
        }
    }

    public function checkout(){
        if (!Auth::check()) {
            return Redirect::route('login')->with('error', 'Please log in before checking out.');
        }
        return view('products.checkout');        
    }
    public function storeCheckout(Request $request){
        if (!Auth::check()) {
            return Redirect::route('login')->with('error', 'Please log in before completing checkout.');
        }
        
        $payload = $request->all();
        $payload['user_id'] = Auth::id();
        $checkout = Order::create($payload);
        
        return Redirect::route('products.pay');
    }
    
    public function payWithPaypal(){
        return view('products.pay');
    }
    public function success(){

        $deleteitems = Cart::where('user_id',Auth::user()->id);
        $deleteitems->delete();
        if($deleteitems){
            Session::forget('price');
            return view('products.success');

        }
    }
    public function showMenu()
{
    $desserts = collect();
    $drinks   = collect();
    $burgers  = collect();
    $dishes   = collect();

    return view('products.menu', compact('desserts', 'drinks', 'burgers', 'dishes'));
}

     public function BookTables(Request $request)
{
    // Validate input
    $request->validate([
        'first_name' => 'required|string',
        'last_name' => 'required|string',
        'date' => 'required|date',
        'time' => 'required|string',
        'phone' => 'required|string',
        'message' => 'nullable|string',
    ]);

    // Convert date to Y-m-d format for MySQL
    $bookingDate = Carbon::parse($request->date)->format('Y-m-d');

    // Optional: check if date is in the future
    if ($bookingDate >= date('Y-m-d')) {
        $bookTables = Booking::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'date' => $bookingDate, // now in correct format
            'time' => $request->time,
            'phone' => $request->phone,
            'message' => $request->message,
            'user_id' => Auth::user()->id,
        ]);

        return redirect()->route('home')
            ->with(['date' => 'Table booked successfully!', 'alert-class' => 'alert-success']);
    } else {
        return redirect()->route('home')
            ->with('date', 'Invalid date. Choose a date in the future.');
    }
}

 public function menu(){

        $desserts = Product::select()->where("type" , "desserts")->orderby('id','desc')->take(8)->get();
        $drinks = Product::select()->where("type" , "drinks")->orderby('id','desc')->take(8)->get();
        $burgers = Product::select()->where("type" , "burgers")->orderby('id','desc')->take(8)->get();
        $dishes = Product::select()->where("type" , "dishes")->orderby('id','desc')->take(8)->get();
        return view('products.menu', compact('desserts', 'drinks', 'burgers', 'dishes'));
    }

    public function writereview(){

        
        return view('users.writereview');
    }



    
}