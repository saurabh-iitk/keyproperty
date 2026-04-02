<!-- Ask for Price Modal -->
<div class="modal fade" id="askforprice" tabindex="-1" role="dialog" aria-labelledby="askforprice" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Ask for Price : <strong id="property_title"></strong></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="top_message">
				</div>
				<div class="form-group step1">
					<label for="">Name</label>
					<input type="text" id="name" class="form-control" maxlength="100" required>
				</div>

				<div class="form-group step1">
					<label for="">Email</label>
					<input type="email" class="form-control" id="email" maxlength="100" required>
				</div>

				<div class="form-group step1">
					<label for="mobile">Mobile No.</label>
					<input type="number" class="form-control" id="mobile" pattern="[0-9]{10}" title="Please enter a 10-digit mobile number" required>
				</div>

				<input type="hidden" id="property_id" value="">
				<input type="hidden" id="lead_id">

				<div class="form-group step2">
					<label for="">OTP</label>
					<input type="number" maxlength="6" class="form-control" id="otp">
					<a href="javascript:void(0);" id="resend_otp" onclick="resend_otp()">Resend OTP</a>
				</div>
				<div class="message">
				</div>
			</div>

			<div class="modal-footer float-left">
				<input type="button" name="submit" value="Submit" class="btn-md btn btn-primary step1" onclick="send_otp()">
				<input type="button" name="submit" value="Verify" class="btn-md btn btn-primary step2" onclick="verify_otp()">
				<button type="button" class="btn btn-secondary btn-md " data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>



<script>

function validateEmail(email) {
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(email);
}

function validateMobileNumber(mobileNumber) {
    var mobileNumberPattern = /^\d{10}$/;
    return mobileNumberPattern.test(mobileNumber);
}

function save_lead(property_name, id) {
	$('#askforprice').modal('show');
	$('#property_title').html(property_name);
	$('#property_id').val(id);
	$('.message').html('');
	$('.step1').fadeIn();
	$('.step2').fadeOut();
	$('.message').fadeOut();
	$('.top_message').hide();
}

	
function send_otp(value)
{
	$('.step1').fadeIn();
	$('.step2').fadeOut();
	$('.message').fadeOut();
	$('.top_message').hide();

	var property_id = $('#property_id').val();
	var name = $('#name').val();
	var email = $('#email').val();
	var mobile = $('#mobile').val();

	if (!validateEmail(email))
	{
		$('.top_message').show().css('color', 'red').html('Invalid Email ID');
		return false;
    }
	else if (!validateMobileNumber(mobile))
	{
		$('.top_message').show().css('color', 'red').html('Invalid Mobile No.');
		return false;
    }
	else
	{
		$.ajax({
			type:'post',
			url: '{{route('saveLead')}}',
			data: {property_id:property_id, name:name, email:email, mobile:mobile},
			cache:false,
			success: function (response) 
			{
				if(response.action=='OTP_SENT')
				{
					$('.step1').hide();
					$('.step2').show();
					$('.top_message').show().css('color', 'green').html('We have sent the OTP on given Mobile No.');
					$('#lead_id').val(response.lead_id);
				}
			},
		});
	}
}

function resend_otp()
{
	var lead_id = $('#lead_id').val();
	console.log(lead_id);
	$.ajax({
		type:'post',
		url: '{{route('resendOtp')}}',
		data: {lead_id:lead_id},
		cache:false,
		success: function (response) 
		{
			if(response.action=='OTP_RESENT')
			{
				$('.top_message').css('color', 'green');
				$('.top_message').show().html('We have resent the OTP on given Mobile No.');
			}
		},
	});
}

function verify_otp()
{
	var property_id = $('#property_id').val();
	var lead_id = $('#lead_id').val();
	var otp = $('#otp').val();
	$('.top_message').hide();
	
	$.ajax({
		type:'post',
		url: '{{route('verifyOtp')}}',
		data: {property_id:property_id, otp:otp, lead_id:lead_id },
		cache:false,
		success: function (response) 
		{
			if(response.action=='OTP_MATCHED')
			{
				$('.step2').hide();
				$('.step1').hide();
				$('.message').html(response.message).show();
			}
			else
			{
				$('.top_message').show().css('color', 'red').html('Entered OTP does not match');
			}
		},
	});
}

</script>