@extends('layouts.app')

@section('content')
<section class="home-slider owl-carousel">
      <div class="slider-item" style="background-image: url({{ asset('assets/images/bg_3.jpg') }});" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
        <div class="container">
          <div class="row slider-text justify-content-center align-items-center">

            <div class="col-md-7 col-sm-12 text-center ftco-animate">
            	<h1 class="mb-3 mt-5 bread">Payment Success</h1>
	            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>Success</span></p>
            </div>

          </div>
        </div>
      </div>
</section>

<section class="ftco-section ftco-cart">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="alert alert-success p-5">
                    <i class="icon-check" style="font-size: 80px; color: #28a745;"></i>
                    <h2 class="mt-4 mb-3">Payment Successful!</h2>
                    <p class="lead">Thank you for your purchase!</p>
                    <p>Your order has been successfully processed and your cart has been cleared.</p>
                    <p>You will receive a confirmation email shortly.</p>
                    
                    <div class="mt-5">
                        <a href="{{ route('home') }}" class="btn btn-primary py-3 px-5">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
