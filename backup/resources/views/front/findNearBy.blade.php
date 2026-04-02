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
        margin-top: -57px;
    }

    .custom-prev-step {
        float: right;
        margin-top: 24px;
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
        <h1 class="text-center p-2">Find NearBy</h1>
        <div class="flex-container">
            <div class="col-md-5">
                {{-- <div class="col-md-6"> --}}
                    <form id="multi-step-form" method="post" action="{{ route('find-near-by-save') }}">
                        @csrf
                        <input type="hidden" name="hidden_id" value="{{ $id }}">
                        <div class="form-step" id="step-1">
                            <h2>Step 1</h2>
                            <div class="form-group">
                                <label for="action_type">Choose:</label>
                                <select class="form-control" id="action_type" name="action_type">
                                    <option value="">--Choose option--</option>
                                    <option value="BUY">Buy</option>
                                    <option value="SELL">Sell</option>
                                    <option value="RENT">Rent</option>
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
                            <button class="btn btn-primary next-step">Next</button>
                        </div>
                        <div class="form-step" id="step-2" style="display: none;">
                            <h2>Step 2</h2>
                            <div class="form-group">
                                <label for="city">City:</label>
                                <input type="text" class="form-control" id="city" name="city">
                            </div>
                            <button class="btn btn-primary next-step">Next</button>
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
                                    <option value="HOUSE">House</option>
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
                            <button class="btn btn-primary next-step">Next</button>
                        </div>
                        <div class="form-step" id="step-4" style="display: none;">
                            <h2>Step 4</h2>
                            <div class="form-group">
                                <label for="budget">Budget:</label>
                                <input type="text" class="form-control" id="budget" name="budget">
                            </div>
                            <button class="btn btn-primary next-step">Next</button>
                        </div>
                        <div class="form-step" id="step-5" style="display: none;">
                            <h2>Step 5</h2>
                            <div class="form-group">
                                <label for="phone">Phone/Whatsapp Number:</label>
                                <input type="number" class="form-control" id="phone" name="phone">
                            </div>
                            <button class="btn btn-primary next-step">Next</button>
                            <button class="btn btn-primary custom-prev-step" style="display: none;">Previous</button>
                        </div>
                        <button class="btn btn-primary prev-step">Previous</button>
                        <button class="btn btn-success submit-button">Submit</button>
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

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        var currentStep = 1;
        var totalSteps = 5;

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

@include('front.layout.footer')
