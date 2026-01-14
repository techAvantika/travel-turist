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
            <form name="searchForm" id="searchForm" method="post" action="{{ url('/') }}">
                @csrf
                <div class="search-grid">
                    <div class="search-item">
                        <label>SELECT AIRPORT</label>
                        <input type="text" id="airport" name="airport" placeholder="Type airport name"
                            value="{{ $airportDet ? $airportDet->Name.'('. $airportDet->IATA_FAA.')':'' }}">
                        <span style="color:red">@error('airport'){{ $message }}@enderror</span>
                        <input type="hidden" id="airport_id" name="airport_id"
                            value="{{ old('airport',$airport)}}">
                        <ul id="airportList"></ul>

                    </div>
                    <div class="search-item">
                        <label>SERVICE TYPE</label>
                        <select id="service_type" name="service_type">
                            <option value="">Select</option>
                            <option value="1" {{ old('service_type',$service_type) == 1 ? 'selected' : ''  }}>Arrival</option>
                            <option value="2" {{ old('service_type',$service_type) == 2 ? 'selected' : ''  }}>Departure</option>
                            <option value="3" {{ old('service_type',$service_type) == 3 ? 'selected' : ''  }}>Transit</option>
                        </select>
                        <span style="color:red">@error('service_type'){{ $message }}@enderror</span>
                    </div>
                    <div class="search-item">
                        <label>SERVICE DATE</label>
                        <input type="date" id="serviceDate" name="serviceDate" value="{{ old('serviceDate',$serviceDate) }}">
                        <span style="color:red">@error('serviceDate'){{ $message }}@enderror</span>

                    </div>

                    <div class="search-item search-btn-wrap">
                        <input type="submit" class="search-btn" name="sbtn" id="sbtn" value="SEARCH">
                    </div>

                </div>
            </form>
        </div>
</section>
@if(!empty($products))
<div class="page-wrapper">
    @foreach($products as $product)
    
        <div class="service-card">
            <!-- LEFT IMAGE -->
            <div class="service-image">
                <img src="" alt="Meet and Greet">
            </div>

            <!-- MIDDLE CONTENT -->
            <div class="service-content">
                <span class="badge">✔ Assured</span>
                <h2>{{ $product['product_name'] }}</h2>
                <p class="airport">{{ $airportDet->Name }} ({{ $airportDet->IATA_FAA }})</p>
                <div class="">
                    <p>{{ $product['mdesc'] }}</p>
                </div>

                <a href="#" class="desc-link">Service Description</a>
            </div>

            <!-- RIGHT PRICE BOX -->
            <div class="price-box">
                <p class="included">INCLUDED IN THIS PRICE</p>
                <p class="hours">{{ $product['service_hours'] }} hours Service</p>

                <button class="book-btn">Book This Now</button>

                <p class="price">{{ $product['currency'] .' '. $product['service_fees'] }}</p>
                <p class="people">1 Adult | 0 Child | 0 Infant</p>
            </div>
        </div>

    @endforeach
</div>
@endif
