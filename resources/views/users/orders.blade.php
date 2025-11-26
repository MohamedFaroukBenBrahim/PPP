@extends('layouts.app')
@section('content')
<section class="home-slider owl-carousel">
      <div class="slider-item" style="background-image: url({{asset('assets/images/bg_3.jpg')}});" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
        <div class="container">
          <div class="row slider-text justify-content-center align-items-center">

            <div class="col-md-7 col-sm-12 text-center ftco-animate">
            	<h1 class="mb-3 mt-5 bread">My Orders</h1>
	            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>My Orders</span></p>
            </div>

          </div>
        </div>
      </div>
    </section>

<section class="ftco-section ftco-cart">
			<div class="container">
				<div class="row">
    			<div class="col-md-12 ftco-animate">
    				<div class="cart-list">
	    				<table class="table-dark" style="width:1300px">
						    <thead style="background-color: #c49b63; height: 60px" class="thead-primary">
						      <tr class="text-center">
						        <th>Order #</th>
						        <th>Name</th>
						        <th>Phone</th>
						        <th>Address</th>
						        <th>Total Price</th>
						        <th>Status</th>
						        <th>Date</th>
						        <th>Write Reviews</th>
						      </tr>
						    </thead>
						    <tbody>
                            @if($orders->count()>0)
                                @foreach ($orders as $order)
                                <tr class="text-center" style="height: 100px">
                                    <td class="product-name">
                                        <h3>#{{ $order->id }}</h3>
                                    </td>
                                    
                                    <td class="product-name">
                                        <h4>{{ $order->first_name }} {{ $order->last_name }}</h4>
                                        <p>{{ $order->email }}</p>
                                    </td>
                                    
                                    <td class="price">{{ $order->phone }}</td>
                                    
                                    <td class="product-name">
                                        <p>{{ $order->adress }}</p>
                                        <p>{{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}</p>
                                    </td>
                                    
                                    <td class="price">${{ $order->price }}</td>
                                    
                                    <td class="quantity">
                                        <span class="badge" style="padding: 10px 15px; font-size: 14px; background-color: {{ $order->status == 'Delivered' ? '#bfcf12ff' : ($order->status == 'Processing' ? '#ffc107' : '#17a2b8') }}; color: {{ $order->status == 'Processing' ? '#000' : '#fff' }};">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    
                                    <td class="price">{{ $order->created_at->format('M d, Y') }}</td>
                                    
                                    <td class="text-center">
                                        @if($order->status == 'Confirmed')
                                            <a class="btn btn-primary" href="{{ route('write.review') }}">Write Review</a>
                                        @else
                                            <p>Not Available</p>
                                        @endif
                                    </td>
                                </tr><!-- END TR-->
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8">
                                        <div class="alert alert-info text-center mt-3">
                                            <h4>No orders yet</h4>
                                            <p>You haven't placed any orders. <a href="{{ route('products.menu') }}" class="alert-link">Start shopping now!</a></p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
						    </tbody>
						  </table>
					  </div>
    			</div>
    		</div>
			</div>
		</section>
@endsection