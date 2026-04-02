@include('front.layout.header')
@include('front.layout.navbar')

<style>
    .container {
        margin-top: 50px;
        margin-bottom: 20px;
    }

    .text-center {
        margin-bottom: 30px;
    }

    .image-container {
        width: 300px;
        height: 100px;
        float: right;
    }

    .prev-step {
        float: right;
        margin-top: -54px;
        margin-left: 66px
    }

    .custom-prev-step {
        float: right;
        margin-top: 24px;
    }
    .previous{
        margin-top: 10%;
    margin-right: 58%
    }
    
    .next{
        margin-left: 144px
    }
    
        /* @media (max-width: 768px) {
            .next {
            margin-left: 144px;
        }
        } */

        @media (max-width: 430px) {
        .next {
            margin-top: -55%
        }
            
        }

    .flex-container {
        display: flex;
        justify-content: space-between;
        }
    
        .flex-container > div {
        line-height: 75px;
        font-size: 30px;
        }
        /* .rounded {
        border-radius:50% !important; 
        } */
        
</style>
<section class="our-listing bgc-f7 pb30-991">
    <div class="container">
        <h1 class="text-center p-2">Find Nearby</h1>
        <div class="flex-container">
            <div class="col-md-5">
                {{-- <div class="col-md-6"> --}}
                    <form id="multi-step-form" method="post" action="{{ url('/find-near-by-store') }}">
                        @csrf
                        <div class="form-step" id="step-1">
                            <h2>Step 1</h2>
                            <div class="form-group">
                                <label for="action_type">Choose:</label>
                                <select class="form-control" id="action_type" name="action_type">
                                    <option value="">--Choose option--</option>
                                    <option value="BUY">Buy</option>
                                    <option value="SELL">Sell</option>
                                    {{-- <option value="RENT">Rent</option> --}}
                                </select>
                            </div>
                            <div class="form-group" id="rent-options" style="display: none;">
                                <label for="rent-type">Rent Type:</label>
                                <select class="form-control" id="rent-type" name="rent-type">
                                    <option value="">--Choose one--</option>
                                    <option value="FOR RENT">For Rent</option>
                                    <option value="TO RENT">To Rent</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end pt-3">
                                <button class="btn btn-primary next-step">Next</button>
                             </div>
                        </div>
                        <div class="form-step" id="step-2" style="display: none;">
                            <h2>Step 2</h2>
                            <div class="form-group">
                                <label for="city">City:</label>
                                <input type="text" class="form-control" id="city" name="city">
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                  <button class="btn btn-primary prev-step previous" id="previous">Previous</button>
                                </div>
                                <div class="col-sm-6">
                                  <button class="btn btn-primary next-step next">Next</button>
                                </div>
                              </div>
                            {{-- <button class="btn btn-primary prev-step" id="previous">Previous</button>
                            <button class="btn btn-primary next-step">Next</button> --}}
                        </div>
                        <div class="form-step" id="step-3" style="display: none;">
                            <h2>Step 3</h2>
                            <div class="form-group">
                                <label for="property_type">Property Type:</label>
                                <select class="form-control" id="property_type" name="property_type">
                                    <option value="">--Choose Option--</option>
                                    <option value="RESIDENTIAL">Residential</option>
                                    <option value="COMMERCIAL">Commercial</option>
                                </select>
                            </div>
                            <div class="form-group" id="residential-type" style="display: none;">
                                <label for="residential-type">Residential Type:</label>
                                <select class="form-control" id="residential-type" name="residential-type">
                                    <option value="">--Select one--</option>
                                    <option value="APARTMENT">Apartment</option>
                                    <option value="HOUSE">Villa</option>
                                    <option value="PLOT">plot</option>
                                    <option value="HOUSE">Builder House</option>
                                    <option value="HOUSE">PentHouse</option>
                                    <option value="HOUSE">Independent House</option>

                                </select>
                            </div>
                            <div class="form-group" id="bedroom_type" style="display: none;">
                                <label for="bedroom_type">Bedroom_type:</label>
                                <select class="form-control" id="bedroom_type" name="bedroom_type">
                                    <option value="">--Choose one--</option>
                                    <option value="1BHK">1 bhk</option>
                                    <option value="2BHK">2 bhk</option>
                                    <option value="3BHK">3 bhk</option>
                                    <option value="4BHK">4 bhk</option>
                                    <option value="5BHK">5 bhk</option>
                                </select>
                            </div>
                            <div class="form-group" id="commercial-type" style="display: none;">
                                <label for="commercial-type">Commercial Type:</label>
                                <select class="form-control" id="commercial-type" name="commercial_type">
                                    <option value="">--Select one--</option>
                                    <option value="SHOP">Shop</option>
                                    <option value="SHOWROOM">Showroom</option>
                                    <option value="OFFICE">Office</option>
                                    <option value="CO-WORKING">Co-Working</option>
                                </select>
                            </div>
                            <div class="form-step" id="size" style="display: none;">
                                <label for="size">Size:</label>
                                <input type="text" class="form-control" id="size" name="size">
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                  <button class="btn btn-primary prev-step previous" id="previous">Previous</button>
                                </div>
                                <div class="col-sm-6">
                                  <button class="btn btn-primary next-step next">Next</button>
                                </div>
                              </div>
                            
                        </div>
                        <div class="form-step" id="step-4" style="display: none;">
                            <h2>Step 4</h2>
                            <div class="form-group">
                                <label for="budget">Budget:</label>
                                <input type="number" class="form-control" id="budget" name="budget">
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                  <button class="btn btn-primary prev-step previous" id="previous">Previous</button>
                                </div>
                                <div class="col-sm-6">
                                  <button class="btn btn-primary next-step next">Next</button>
                                </div>
                              </div>
                              
                        </div>
                        <div class="form-step" id="step-5" style="display: none;">
                            <h2>Step 4</h2>
                            <div class="form-group">
                                <label for="budget">Name:</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                  <button class="btn btn-primary prev-step previous" id="previous">Previous</button>
                                </div>
                                <div class="col-sm-6">
                                  <button class="btn btn-primary next-step next">Next</button>
                                </div>
                              </div>
                        </div>
                        <div class="form-step" id="step-6" style="display: none;">
                            <h2>Step 4</h2>
                            <div class="form-group">
                                <label for="budget">Email:</label>
                                <input type="email" class="form-control emailval" id="email" name="email" onblur="validate_email()" required>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                  <button class="btn btn-primary prev-step previous" id="previous">Previous</button>
                                </div>
                                <div class="col-sm-6">
                                  <button class="btn btn-primary next-step next">Next</button>
                                </div>
                              </div>
                        </div>
                        <div class="form-step" id="step-7" style="display: none;">
                            <h2>Step 5</h2>
                            <div class="form-group">
                                <label for="phone">Phone/Whatsapp Number:</label>
                                <input type="number" class="form-control phoneval" id="phone" name="phone" onblur="validate_phone()" required>
                            </div>
                            <button class="btn btn-primary next-step">Next</button>
                            <button class="btn btn-primary custom-prev-step" style="display: none;">Previous</button>
                        </div>
                        <button class="btn btn-success submit-button">Submit</button>
                        {{-- <button class="btn btn-primary prev-step" >Previous</button> --}}
                    </form>
                {{-- </div> --}}
            </div>
            <div class="col-md-6">
                {{-- <hr class="text-center w-50"> --}}
                <img src="https://citylocal101.com/media/blog/best_real_estate_websites.jpg" alt="Image"
                    class="img-fluid rounded">
            </div>
          </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        var currentStep = 1;
        var totalSteps = 7;

        function updateButtons() {
            if (currentStep === 1) {
                $('.prev-step').hide();
            } else {
                $('.prev-step').show();
            }

            if (currentStep === totalSteps) {
                $('.next-step').hide();
                $('.prev-step').hide();
                $('.custom-prev-step').show();
                $('.submit-button').show();
            } else {
                $('.next-step').show();
                $('.submit-button').hide();
            }
        }

        $('.next-step').click(function(e) {
            e.preventDefault();
            var currentField = $('#step-' + currentStep).find('input, select');
            if (currentField.val().trim() !== '') {
                currentStep++;
                if (currentStep <= totalSteps) {
                    $('.form-step').hide();
                    $('#step-' + currentStep).show();
                    updateButtons();
                }
            }
        });

        $('.prev-step').click(function(e) {
            e.preventDefault();
            currentStep--;
            if (currentStep >= 1) {
                $('.form-step').hide();
                $('#step-' + currentStep).show();
                updateButtons();
            }
        });

        $('.custom-prev-step').click(function(e) {
            e.preventDefault();
            currentStep--;
            if (currentStep >= 1) {
                $('.form-step').hide();
                $('#step-' + currentStep).show();
                updateButtons();
            }
        });

        $('#action_type').change(function() {
            if ($(this).val() === "RENT") {
                $('#rent-options').show();
            } else {
                $('#rent-options').hide();
            }
        });

        $('#property_type').change(function() {
            if ($(this).val() === "RESIDENTIAL") {
                $('#residential-type').show();
                $('#bedroom_type').show();
                $('#commercial-type').hide();
                $('#size').hide();
            } else if ($(this).val() === "COMMERCIAL") {
                $('#residential-type').hide();
                $('#bedroom_type').hide();
                $('#commercial-type').show();
                $('#size').show();
            } else {
                $('#residential-type').hide();
                $('#bedroom_type').hide();
                $('#commercial-type').hide();
                $('#size').hide();
            }
        });

        $('.prev-step').hide();
        $('.submit-button').hide();
        updateButtons();

    });
</script>

{{-- Email And Mobile Validation  --}}
<script>
    function validateEmail(email) {
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailPattern.test(email);
    }
    
    
    function validateMobileNumber(mobileNumber) {
        var mobileNumberPattern = /^\d{10}$/;
        return mobileNumberPattern.test(mobileNumber);
    }

    function validate_email() {
        var email = document.getElementsByClassName("emailval")[0].value;
        if (!validateEmail(email))
    	{
    		alert("Please provide a valid Email address.");
    		document.getElementsByClassName("emailval")[0].value = "";
    		return false;
        }
    }

    function validate_phone() {
        var phoneNumber = document.getElementsByClassName("phoneval")[0].value;
        if (!validateMobileNumber(phoneNumber))
    	{
    		alert("Please provide a valid Mobile No.");
    		document.getElementsByClassName("phoneval")[0].value = "";
    		return false;
        }
    }
</script>

@include('front.layout.footer')
