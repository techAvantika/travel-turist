@extends('layouts.app')
@section('content')
    <section class="hero">
        <div class="overlay"></div>

        <div class="booking-box">

            <!-- tabs -->
            <div class="tab-menu">
                <button class="tab active">Meet and Greet</button>
                <button class="tab">Airport Transfer</button>
                <button class="tab">Airport Lounges</button>
            </div>

            <h3 class="booking-title">Meet and Greet Airport Services - Book Online Now</h3>

            <form class="booking-form">
                <div class="form-group">
                    <label>Select Airport</label>
                    <select>
                        <option>Select Airport</option>
                        <option>Dubai</option>
                        <option>Singapore</option>
                        <option>Paris</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Select Service</label>
                    <select>
                        <option>Select</option>
                        <option>Arrival</option>
                        <option>Departure</option>
                        <option>Transfer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Traveller Type</label>
                    <select>
                        <option>1 Adult - Economy</option>
                        <option>2 Adults</option>
                        <option>Family Package</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Travel Date</label>
                    <input type="date">
                </div>

                <button class="btn-search">SEARCH</button>
            </form>

        </div>
    </section>
@endsection