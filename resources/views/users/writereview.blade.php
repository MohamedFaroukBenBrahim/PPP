@extends('layouts.app')

@section('content')
<section class="home-slider owl-carousel">
      <div class="slider-item" style="background-image: url({{ asset('assets/images/bg_3.jpg') }});" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
        <div class="container">
          <div class="row slider-text justify-content-center align-items-center">
            <div class="col-md-7 col-sm-12 text-center ftco-animate">
            	<h1 class="mb-3 mt-5 bread">Write Review</h1>
	            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>Write Review</span></p>
            </div>
          </div>
        </div>
      </div>
</section>

<section class="ftco-section">
    <div class="container">
      @if(session('review'))
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="alert alert-success">
                    {{ session('review') }}
                </div>
            </div>
        </div>
      @endif
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="ftco-bg-dark p-4 p-md-5">
                    <h3 class="mb-4" style="color: #c49b63;">Share Your Experience</h3>
                    <form action="{{ route('process.write.review') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="review" style="color: #c49b63;">Your Review</label>
                            <textarea name="review" id="review" cols="30" rows="7" class="form-control" placeholder="Write your review here..." required></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary py-3 px-5">Submit Review</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection