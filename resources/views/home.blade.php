@extends('layouts.app')
@section('title', 'Travel Tourist')

@section('content')
    <style>
        #airportList {
            border: 1px solid #ddd;
            max-height: 200px;
            overflow-y: auto;
        }

        #airportList li {
            padding: 8px;
            cursor: pointer;
        }

        #airportList li:hover {
            background: #f1f1f1;
        }
    </style>
    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center">
        <div class="hero-overlay">
            <h4 class="hero-content">Meet and Greet Service</h4>
            <!-- SEARCH BOX -->
            <div class="hero-search">
                <!-- @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        {{ $error }}<br />
                                    @endforeach
                                </ul>
                            </div>
                        @endif -->
                <form name="searchForm" id="searchForm" method="post" action="{{ url('/') }}">
                    @csrf
                    <div class="search-grid">
                        <div class="search-item">
                            <label>SELECT AIRPORT</label>
                            <input type="text" id="airport" name="airport" value="{{ old('airport') }}" placeholder="Type airport name" autocomplete="off">
                            <span style="color:red">@error('airport'){{ $message }}@enderror</span>
                            <input type="hidden" id="airport_name" name="airport_name" value="{{ old('airport_name') }}">
                            <ul id="airportList"></ul>

                        </div>
                        <div class="search-item">
                            <label>SERVICE TYPE</label>
                            <select id="service_type" name="service_type">
                                <option value="">Select</option>
                                <option value="1" {{ old('service_type') == '1' ? 'selected' : '' }}>Arrival</option>
                                <option value="2" {{ old('service_type') == '2' ? 'selected' : '' }}>Departure</option>
                                <option value="3" {{ old('service_type') == '3' ? 'selected' : '' }}>Transit</option>
                            </select>
                            <span style="color:red">@error('service_type'){{ $message }}@enderror</span>
                        </div>
                        <div class="search-item">
                            <label>SERVICE DATE</label>
                            <input type="date" id="serviceDate" name="serviceDate" value="{{ old('serviceDate')}}">
                            <span style="color:red">@error('serviceDate'){{ $message }}@enderror</span>

                        </div>

                        <div class="search-item search-btn-wrap">
                            <input type="submit" class="search-btn" name="sbtn" id="sbtn" value="SEARCH">
                        </div>

                    </div>
                </form>
            </div>
    </section>

    <!-- Featured Destinations -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Services</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow">
                        <img src="{{ asset('assets/img/meet-and-greet.jpg') }}" class="card-img-top" alt="meet and greet">
                        <div class="card-body">
                            <h5 class="card-title">Meet And Greet</h5>
                            <p class="card-text">From fast-track clearance through arrivals or departures to helping with
                                transfers, baggage & family travel, we ensure a swift, smooth and safe passage through the
                                airport to make the airport something to look forward to - for you, your clients or your
                                loved ones.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-warning">
                                    <i class="fas fa-star"></i> 4.8
                                </span>
                                <span class="fw-bold text-primary">Book Now</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow">
                        <img src="{{ asset('assets/img/lounge.jpg') }}" class="card-img-top" alt="Airport Lounge">
                        <div class="card-body">
                            <h5 class="card-title">Airport Lounge</h5>
                            <p class="card-text">Travelling for Business or Leisure, Airport Lounges are the perfect treat
                                for you and your loved ones. Now you can relax, eat, or catch up with work at our partner
                                lounges arround the globe with our pre-bookable aiport lounge service.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-warning">
                                    <i class="fas fa-star"></i> 4.9
                                </span>
                                <span class="fw-bold text-primary">Book Now</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow">
                        <img src="{{ asset('assets/img/transfer.jpg') }}" class="card-img-top" alt="airport transfer">
                        <div class="card-body">
                            <h5 class="card-title">Airport Transfer</h5>
                            <p class="card-text">Getting from A to B in a foreign country can often be a stressful
                                experience. Airport transfers are the perfect solution to this problem which comes in
                                different forms; Airport shuttle, Minibus or even a Private Taxi or Coach all offering a
                                direct transfer to your resort.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-warning">
                                    <i class="fas fa-star"></i> 4.7
                                </span>
                                <span class="fw-bold text-primary">Book Now</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Why Choose Us</h2>
                <p class="text-muted">We make your travel dreams come true</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-shield-alt fa-3x text-primary"></i>
                    </div>
                    <h5>Safe & Secure</h5>
                    <p class="text-muted">Your safety is our top priority with 24/7 support</p>
                </div>

                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-dollar-sign fa-3x text-primary"></i>
                    </div>
                    <h5>Best Prices</h5>
                    <p class="text-muted">Competitive prices with no hidden fees</p>
                </div>

                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                    <h5>Expert Guides</h5>
                    <p class="text-muted">Professional local guides for authentic experiences</p>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        const input = document.getElementById('airport');
        const list = document.getElementById('airportList');
        const hiddenAirportName = document.getElementById('airport_name');

        input.addEventListener('keyup', function () {
            const value = this.value.trim();

            hiddenAirportName.value = ''; // reset selection

            if (value.length < 3) {
                list.innerHTML = '';
                return;
            }

            fetch('/airport-search', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ keyword: value })
            })
                .then(res => res.json())
                .then(data => {
                    list.innerHTML = '';

                    if (data.length === 0) {
                        list.innerHTML = '<li class="no-result">No airports found</li>';
                        return;
                    }

                    data.forEach(airport => {
                        const li = document.createElement('li');
                        li.textContent = airport.Name + ' (' + airport.IATA_FAA + ')';

                        //CLICK TO SELECT
                        li.addEventListener('click', function () {
                            input.value = airport.Name + ' (' + airport.IATA_FAA + ')';
                            hiddenAirportName.value = airport.Name;   // store ID
                            list.innerHTML = '';
                        });

                        list.appendChild(li);
                    });
                });
        });

        // Close suggestion box when clicking outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.airport-search')) {
                list.innerHTML = '';
            }
        });
        $('#airport').autocomplete({
            source: airports, // your airport list / API
            minLength: 1 // 👈 shows only after typing 1 character
        });
    </script>
@endpush