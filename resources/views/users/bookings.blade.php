@extends('layouts.app')
@section('content')
<section class="home-slider owl-carousel">
      <div class="slider-item" style="background-image: url({{asset('assets/images/bg_3.jpg')}});" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
        <div class="container">
          <div class="row slider-text justify-content-center align-items-center">

            <div class="col-md-7 col-sm-12 text-center ftco-animate">
            	<h1 class="mb-3 mt-5 bread">My Bookings</h1>
	            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>My Bookings</span></p>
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
						        <th>Booking #</th>
						        <th>Name</th>
						        <th>Phone</th>
						        <th>Date & Time</th>
						        <th>Message</th>
						        <th>Status</th>
						        <th>Booked On</th>
						        <th>Write Review</th>
						      </tr>
						    </thead>
						    <tbody>
                            @if($bookings->count()>0)
                                @foreach ($bookings as $booking)
                                <tr class="text-center" style="height: 100px">
                                    <td class="product-name">
                                        <h3>#{{ $booking->id }}</h3>
                                    </td>
                                    
                                    <td class="product-name">
                                        <h4>{{ $booking->first_name }} {{ $booking->last_name }}</h4>
                                    </td>
                                    
                                    <td class="price">{{ $booking->phone }}</td>
                                    
                                    <td class="product-name">
                                        <p><strong>{{ $booking->date }}</strong></p>
                                        <p>{{ $booking->time }}</p>
                                    </td>
                                    
                                    <td class="product-name">
                                        <p>{{ $booking->message ?? 'No message' }}</p>
                                    </td>
                                    
                                    <td class="quantity">
                                        <span class="badge" style="padding: 10px 15px; font-size: 14px; background-color: {{ $booking->status == 'Confirmed' ? '#28a745' : ($booking->status == 'Pending' ? '#ffc107' : '#17a2b8') }}; color: {{ $booking->status == 'Pending' ? '#000' : '#fff' }};">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                    
                                    <td class="price">{{ $booking->created_at->format('M d, Y') }}</td>
                                    
                                    <td class="text-center">
                                        @if($booking->status == 'Confirmed')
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
                                            <h4>No table bookings yet</h4>
                                            <p>You haven't booked any tables. <a href="{{ route('home') }}" class="alert-link">Book a table now!</a></p>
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
