@extends('layouts.app')

@section('content')
<section class="home-slider owl-carousel">
      <div class="slider-item" style="background-image: url({{ asset('assets/images/bg_3.jpg') }});" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
        <div class="container">
          <div class="row slider-text justify-content-center align-items-center">

            <div class="col-md-7 col-sm-12 text-center ftco-animate">
            	<h1 class="mb-3 mt-5 bread">Pay with Paypal</h1>
	            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>Pay with Paypal</span></p>
            </div>

          </div>
        </div>
      </div>
    </section>

    <div class="container">  
        <script src="https://www.paypal.com/sdk/js?client-id=AQujAlkFqhOc2Ee9X0GkMXipx1Lr-zhsS3BARIHpPqVvtEREU7YCOsVhrXOUVtAEnDxn7KY2daGh6BVC&currency=USD"></script>
        <div id="paypal-button-container"></div>
        <script>
            paypal.Buttons({
                createOrder: (data, actions) => {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                currency_code: 'USD',
                                value: '{{ Session::get("price") }}'
                            }
                        }]
                    });
                },
                onApprove: (data, actions) => {
                    return actions.order.capture().then(function(orderData) {
                        console.log('Payment successful:', orderData);
                        window.location.href='http://127.0.0.1:8000/products/success';
                    });
                },
                onError: (err) => {
                    console.error('PayPal error:', err);
                    alert('Payment failed. Please try again.');
                }
            }).render('#paypal-button-container');
        </script>
    </div>
            
@endsection