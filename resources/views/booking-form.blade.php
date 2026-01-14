@extends('layouts.app')

@section('title', 'Book Your Travel - Travel Tourist')

@section('content')
<div class="booking-page-wrapper">
    <div class="row g-4">
        <!-- Left Column: Service Details and Booker Details -->
        <div class="col-lg-8">
            <!-- Service Details Section -->
            <div class="service-details-section">
                <div class="service-image-wrapper">
                    <img src="{{ asset('assets/img/airport-terminal.jpg') }}" alt="Porter Service">
                    <div class="service-info">
                        <h1 class="service-title">Porter Service</h1>
                        <p class="service-location">Delhi International Airport (DEL)</p>
                        
                        <div class="service-inclusions">
                            <div class="inclusion-item">
                                <div class="inclusion-icon">
                                    <i class="fas fa-luggage-cart"></i>
                                </div>
                                <span>Porter Included</span>
                            </div>
                            <div class="inclusion-item">
                                <div class="inclusion-icon">
                                    <i class="fas fa-handshake"></i>
                                </div>
                                <span>Greeter meets at the Baggage Belt</span>
                            </div>
                            <div class="inclusion-item">
                                <div class="inclusion-icon">
                                    <i class="fas fa-door-open"></i>
                                </div>
                                <span>Escort till Airport Exit</span>
                            </div>
                        </div>
                        
                        <div class="cancellation-policy">
                            <div class="inclusion-icon">
                                <i class="far fa-clock"></i>
                            </div>
                            <span>48 hours cancellation policy</span>
                        </div>
                        
                        <a href="#" class="service-description-link">Service Description</a>
                    </div>
                </div>
            </div>
            
            <!-- Booking Form Section -->
            <div class="booker-details-section">
                <form method="POST" action="{{ route('booking.store') }}">
                    @csrf
                    
                    <!-- Arrival Flight Details Section -->
                    <div class="collapsible-section">
                        <button class="collapsible-header" type="button" data-bs-toggle="collapse" data-bs-target="#arrivalFlightDetails" aria-expanded="true" aria-controls="arrivalFlightDetails">
                            <span class="section-title">Flight Details</span>
                            <i class="fas fa-minus collapsible-icon"></i>
                        </button>
                        <div class="collapse show" id="arrivalFlightDetails">
                            <div class="collapsible-content">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group-booking">
                                            <label for="origin_airport">Enter Origin Airport</label>
                                            <input type="text" class="form-control" id="origin_airport" name="origin_airport" value="Indira Gandhi Intl - DEL - Delhi, India">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-booking">
                                            <label for="flight_number">Arrival Flight Number <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="flight_number" name="flight_number" value="3762" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-booking">
                                            <label for="email">Email Id <span style="color: red;">*</span></label>
                                            <input type="email" class="form-control" id="email" name="email" value="" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-booking">
                                            <label for="mobile">Mobile No</label>
                                            <input type="tel" class="form-control" id="mobile" name="phone" value="3748">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-booking">
                                            <label for="arrival_date">Flight Date <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="flight_date" name="flight_date" value="" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-booking">
                                            <label for="arrival_time">Flight Timing (Local Time) <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="flight_time" name="flight_time" value="" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group-booking">
                                            <label for="country_code">Country Code</label>
                                            <select class="form-control" id="country_code" name="country_code">
                                                <option value="+244" selected>(+244) - Angola</option>
                                                <option value="+91">(+91) - India</option>
                                                <option value="+1">(+1) - USA</option>
                                                <option value="+44">(+44) - UK</option>
                                                <option value="+971">(+971) - UAE</option>
                                                <option value="+65">(+65) - Singapore</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-end mt-3">
                                    <button type="button" class="btn btn-success next-btn" onclick="expandPassengerInfo()">Next</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Your Passenger Information Section -->
                    <div class="collapsible-section">
                        <button class="collapsible-header" type="button" data-bs-toggle="collapse" data-bs-target="#passengerInfo" aria-expanded="false" aria-controls="passengerInfo">
                            <span class="section-title">Your Passenger Information</span>
                            <i class="fas fa-plus collapsible-icon"></i>
                        </button>
                        <div class="collapse" id="passengerInfo">
                            <div class="collapsible-content">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="form-group-booking">
                                            <label for="adult">Adult</label>
                                            <select class="form-control passenger-count" id="adult" name="adult" data-type="adult">
                                                <option value="0">0</option>
                                                <option value="1" selected>1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group-booking">
                                            <label for="child">Child</label>
                                            <select class="form-control passenger-count" id="child" name="child" data-type="child">
                                                <option value="0" selected>0</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group-booking">
                                            <label for="infant">Infant</label>
                                            <select class="form-control passenger-count" id="infant" name="infant" data-type="infant">
                                                <option value="0" selected>0</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Passenger Information Section -->
                    <div class="collapsible-section">
                        <button class="collapsible-header" type="button" data-bs-toggle="collapse" data-bs-target="#passengerDetails" aria-expanded="false" aria-controls="passengerDetails">
                            <span class="section-title">Passenger Information</span>
                            <i class="fas fa-plus collapsible-icon"></i>
                        </button>
                        <div class="collapse" id="passengerDetails">
                            <div class="collapsible-content">
                                <div id="passengerDetailsContainer">
                                    <!-- Dynamic passenger rows will be generated here -->
                                    <p class="text-muted">Please select the number of passengers above to generate passenger detail forms.</p>
                                </div>
                                <div class="text-end mt-3">
                                    <button type="button" class="btn btn-success next-btn" onclick="expandNextSection()">Next</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-booking-btn mt-4">Proceed to Payment</button>
                </form>
            </div>
        </div>
        
        <!-- Right Column: Payment Summary -->
        <div class="col-lg-4">
            <div class="payment-summary-box" style="position: sticky; top: 100px;">
                <h3 class="payment-summary-title">Payment Summary</h3>
                <div class="payment-row">
                    <span>Base Price</span>
                    <span>INR 2000</span>
                </div>
                <div class="payment-row">
                    <span>Last Minute Booking Charge</span>
                    <span>INR 300</span>
                </div>
                <div class="payment-row">
                    <span>Discount</span>
                    <span>INR 0</span>
                </div>
                <div class="payment-row total">
                    <span>Total Payable</span>
                    <span>INR 2300</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Buttons -->
<div class="floating-action-buttons">
    <a href="https://wa.me/1234567890" target="_blank" class="fab-button fab-whatsapp" title="WhatsApp">
        <i class="fab fa-whatsapp" style="font-size: 24px;"></i>
    </a>
    <button class="fab-button fab-chat" title="Chat" onclick="alert('Chat feature coming soon!')">
        <i class="fas fa-comments" style="font-size: 24px;"></i>
        <span class="notification-badge">1</span>
    </button>
</div>

@push('scripts')
<script>
    // Handle collapsible icon toggle
    document.addEventListener('DOMContentLoaded', function() {
        const collapseElements = document.querySelectorAll('.collapse');
        
        collapseElements.forEach(function(element) {
            element.addEventListener('show.bs.collapse', function() {
                const header = this.previousElementSibling;
                const icon = header.querySelector('.collapsible-icon');
                if (icon) {
                    icon.classList.remove('fa-plus');
                    icon.classList.add('fa-minus');
                }
            });
            
            element.addEventListener('hide.bs.collapse', function() {
                const header = this.previousElementSibling;
                const icon = header.querySelector('.collapsible-icon');
                if (icon) {
                    icon.classList.remove('fa-minus');
                    icon.classList.add('fa-plus');
                }
            });
        });
        
        // Initialize passenger details on page load
        generatePassengerDetails();
        
        // Watch for changes in passenger count dropdowns
        const passengerCounts = document.querySelectorAll('.passenger-count');
        passengerCounts.forEach(function(select) {
            select.addEventListener('change', function() {
                generatePassengerDetails();
            });
        });
    });
    
    // Function to expand passenger info section when Next button is clicked
    function expandPassengerInfo() {
        const passengerInfoCollapse = document.getElementById('passengerInfo');
        const bsCollapse = new bootstrap.Collapse(passengerInfoCollapse, {
            show: true
        });
        
        // Scroll to passenger info section
        setTimeout(function() {
            passengerInfoCollapse.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 300);
    }
    
    // Function to generate passenger details dynamically
    function generatePassengerDetails() {
        const adultCount = parseInt(document.getElementById('adult').value) || 0;
        const childCount = parseInt(document.getElementById('child').value) || 0;
        const infantCount = parseInt(document.getElementById('infant').value) || 0;
        
        const container = document.getElementById('passengerDetailsContainer');
        container.innerHTML = '';
        
        // If no passengers selected, show message
        if (adultCount === 0 && childCount === 0 && infantCount === 0) {
            container.innerHTML = '<p class="text-muted">Please select the number of passengers above to generate passenger detail forms.</p>';
            return;
        }
        
        let passengerIndex = 0;
        
        // Generate Adult rows
        for (let i = 1; i <= adultCount; i++) {
            passengerIndex++;
            const row = createPassengerRow('adult', i, passengerIndex);
            container.appendChild(row);
        }
        
        // Generate Child rows
        for (let i = 1; i <= childCount; i++) {
            passengerIndex++;
            const row = createPassengerRow('child', i, passengerIndex);
            container.appendChild(row);
        }
        
        // Generate Infant rows
        for (let i = 1; i <= infantCount; i++) {
            passengerIndex++;
            const row = createPassengerRow('infant', i, passengerIndex);
            container.appendChild(row);
        }
    }
    
    // Function to create a passenger detail row
    function createPassengerRow(type, number, index) {
        const rowDiv = document.createElement('div');
        rowDiv.className = 'passenger-detail-row';
        rowDiv.setAttribute('data-passenger-type', type);
        rowDiv.setAttribute('data-passenger-number', number);
        
        const typeLabel = type.charAt(0).toUpperCase() + type.slice(1);
        const title = `${typeLabel} ${number}`;
        
        rowDiv.innerHTML = `
            <div class="passenger-row-header">
                <label class="passenger-label">${title}</label>
            </div>
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <div class="form-group-booking">
                        <label for="passenger_${type}_${number}_title">Title</label>
                        <select class="form-control" id="passenger_${type}_${number}_title" name="passengers[${index}][title]">
                            <option value="">Select</option>
                            <option value="Mr">Mr</option>
                            <option value="Mrs">Mrs</option>
                            <option value="Miss">Miss</option>
                            <option value="Ms">Ms</option>
                            <option value="Dr">Dr</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-booking">
                        <label for="passenger_${type}_${number}_name">Applicant Name</label>
                        <input type="text" class="form-control" id="passenger_${type}_${number}_name" name="passengers[${index}][name]" placeholder="Applicant Name">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-booking">
                        <label for="passenger_${type}_${number}_nationality">Applicant Nationality</label>
                        <select class="form-control" id="passenger_${type}_${number}_nationality" name="passengers[${index}][nationality]">
                            <option value="">Select</option>
                            <option value="IN">India</option>
                            <option value="US">United States</option>
                            <option value="GB">United Kingdom</option>
                            <option value="AE">United Arab Emirates</option>
                            <option value="SG">Singapore</option>
                            <option value="AU">Australia</option>
                            <option value="CA">Canada</option>
                            <option value="DE">Germany</option>
                            <option value="FR">France</option>
                            <option value="ES">Spain</option>
                            <option value="IT">Italy</option>
                            <option value="JP">Japan</option>
                            <option value="CN">China</option>
                            <option value="BR">Brazil</option>
                            <option value="MX">Mexico</option>
                            <option value="ZA">South Africa</option>
                            <option value="NZ">New Zealand</option>
                            <option value="KR">South Korea</option>
                            <option value="TH">Thailand</option>
                            <option value="MY">Malaysia</option>
                            <option value="ID">Indonesia</option>
                            <option value="PH">Philippines</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group-booking">
                        <label for="passenger_${type}_${number}_flight_class">Flight Class</label>
                        <select class="form-control" id="passenger_${type}_${number}_flight_class" name="passengers[${index}][flight_class]">
                            <option value="">Select</option>
                            <option value="Economy">Economy</option>
                            <option value="Premium Economy">Premium Economy</option>
                            <option value="Business">Business</option>
                            <option value="First">First</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="passenger-row-separator"></div>
            <input type="hidden" name="passengers[${index}][type]" value="${type}">
        `;
        
        return rowDiv;
    }
    
    // Function to expand next section (if needed)
    function expandNextSection() {
        // This can be used to expand the next section or proceed
        const submitBtn = document.querySelector('.submit-booking-btn');
        if (submitBtn) {
            submitBtn.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
</script>
@endpush
@endsection
