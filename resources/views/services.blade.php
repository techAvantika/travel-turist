@extends('layouts.app')

@section('title', 'Services - Travel Tourist')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Our Services</h1>
        <p class="lead">Comprehensive travel solutions for your perfect vacation</p>
    </div>
</section>

<!-- Services Grid -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-plane fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Flight Booking</h5>
                        <p class="card-text">Book domestic and international flights at the best prices with flexible options.</p>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-hotel fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Hotel Reservations</h5>
                        <p class="card-text">Find and book the perfect accommodation from budget to luxury hotels worldwide.</p>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-map-marked-alt fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Tour Packages</h5>
                        <p class="card-text">Customized tour packages with guided experiences and local insights.</p>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-car fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Car Rentals</h5>
                        <p class="card-text">Rent a car for your convenience with pickup and drop-off services.</p>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-passport fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Visa Assistance</h5>
                        <p class="card-text">Complete visa processing support for hassle-free international travel.</p>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-headset fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">24/7 Support</h5>
                        <p class="card-text">Round-the-clock customer support for all your travel needs and emergencies.</p>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Ready to Start Your Journey?</h2>
        <p class="lead mb-4">Contact us today and let us plan your perfect vacation</p>
        <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg px-5">Get Started</a>
    </div>
</section>
@endsection