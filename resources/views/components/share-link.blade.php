<style>
    /* shareLink css */
	.social .fbtn {
    width: 50px;
    display: inline-block;
    color: #ffff;
    text-align: center;
    line-height:18px;
    float: left;
	font-size: 18px;
	}
	.social .fa{padding:15px 0px}
	.facebook {
		background-color: #3b5998;
	}

	.twitter {
		background-color: #55acee;
	}

	.whatsapp {
    background-color: #13ce61;
	}

	.linkedin {
    	background-color: #0077B5;
	}

	.share-button.sharer {
	height: 20px;
	float: inline-end;
	}
	.share-button.sharer .social.active.top {
	transform: scale(1) translateY(-10px);
	}
	.share-button.sharer .social.active {
	opacity: 1;
	transition: all 0.4s ease 0s;
	visibility: visible;
	}
	.share-button.sharer .social.top {
	margin-top: -80px;
	transform-origin: 0 0 0;
	}
	.share-button.sharer .social {
	margin-left: -65px;
	opacity: 0;
	transition: all 0.4s ease 0s;
	visibility: hidden;
	}
</style>


<div class="share-button sharer" style="display: block;">
    <button type="button" class="btn share-btn" style="margin-top: -3px; padding-left: 11px;"><i class="fa fa-share-alt"
            aria-hidden="true"></i></button>
    <div class="social top center networks-5 ">

        <a class="fbtn share facebook" href="https://www.facebook.com/sharer/sharer.php?u={{$urlDetail}}"
            target="_blank"><i class="fa fa-facebook"></i></a>
			
        <a class="fbtn share twitter" href="https://twitter.com/intent/tweet?url={{$urlDetail}}"
            target="_blank"><i class="fa fa-twitter"></i></a>
        <a class="fbtn share whatsapp" href="https://wa.me/send?text={{$urlDetail}}"
            target="_blank"><i class="fa fa-whatsapp"></i></a>
		<a class="fbtn share linkedin" href="https://www.linkedin.com/sharing/share-offsite/?url={{$urlDetail}}"
            target="_blank"><i class="fa fa-linkedin"></i></a>
    </div>
</div>

<script>
	$(document).ready(function() {
		$(".share-btn").click(function(e) {
			$('.networks-5').not($(this).next(".networks-5")).each(function() {
				$(this).removeClass("active");
			});
			$(this).next(".networks-5").toggleClass("active");
			e.stopPropagation(); 
		});
		$(document).on('click', function() {
			$('.networks-5').removeClass('active');
		});
	});
</script>
