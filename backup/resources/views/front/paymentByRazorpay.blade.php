@include('front.layout.header')
@include('front.layout.navbar')

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <form>
                <div class="form-group">
                    <label for="amount">Amount to Pay</label>
                    <input type="text" class="form-control" id="amount" value="$500" disabled>
                </div>
                <button type="button" class="btn btn-primary btn-lg btn-block">Pay Now</button>
            </form>
        </div>
    </div>
</div>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

@include('front.layout.footer')
