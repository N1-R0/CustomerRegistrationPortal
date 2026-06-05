@extends('layouts.frontend')



@section('content')


 <!--====================  breadcrumb area ====================-->
 <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url({{asset('frontend/assets/img/banner/contact_us.jpg')}});">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <h1>Contact Us</h1>
                <ul class="breadcrumb">
                    <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li class="active">Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<br/>
<!--====================  End of breadcrumb area  ====================-->


<div class="contact-info-area default-padding">
    <div class="container">
        <h2 style="margin-top:-70px; text-align:center">
            Have Questions or Comments? Share with Us, We're All Ears
        </h2>

        <br/>

        <div class="features-area  bottom-less">
            <div class="container">
                <div class="row">
                    <div class="features">
                        <div class="equal-height col-md-4 col-sm-6" style="height: 331px;">
                            <div class="item mariner">
                                <a href="#">
                                    <div class="icon">
                                        <i class="flaticon-location"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Address</h4>
                                        <p>
                                            Dangote Petroleum Refinery & Petrochemicals,
                                            Lekki Free Trade Zone,
                                            Ibeju Lekki,
                                            Lagos, Nigeria.
                                        </p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="equal-height col-md-4 col-sm-6" style="height: 331px;">
                            <div class="item mariner">
                                <a href="#">
                                    <div class="icon">
                                        <i class="flaticon-email"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Email Us</h4>
                                        <p>
                                            pet-refinery.sales@dangote.com <br/> <br/>
                                        </p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="equal-height col-md-4 col-sm-6" style="height: 331px;">
                            <div class="item mariner">
                                <a href="#">
                                    <div class="icon">
                                        <i class="flaticon-location"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Corporate Head Office:</h4>
                                        <p>
                                            Union Marble House
                                            1 Alfred Rewane Road,
                                            PMB 40032, Falomo Ikoyi,
                                            Lagos, NIGERIA
                                        </p>
                                    </div>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <br/><br/>
        <div class="row contact-bottom-info">
            <!-- Start Maps & Contact Form -->
            <div class="maps-form">
                <div class="col-md-6 maps">
                    <h4>Our Location</h4>
                    <div class="google-maps">
                        <iframe src="https://maps.google.com/maps?q=Dangote+Refinery+and+Petrochemicals+DORC&amp;t=m&amp;z=10&amp;output=embed&amp;iwloc=near" title="%3$s" aria-label="%3$s"></iframe>
                    </div>
                </div>
                <div class="col-md-6 form">
                    <div class="heading">
                        <h4>Contact Us</h4>
                    </div>
                    <form id="contact_us_form" action="{{route('send_contact_message')}}" method="POST" >
                        @csrf
                        <div class="contact_div">
                            <div class="col-md-12 ">
                                <div class="row">
                                    <div class="form-group">
                                        <input required class="form-control" id="contact_us_name" name="contact_us_name" placeholder="Name*" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group">
                                        <input required class="form-control" id="contact_us_email" name="contact_us_email" placeholder="Email*" type="email">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group">
                                        <input required class="form-control" id="contact_us_phone" name="contact_us_phone" placeholder="Phone*" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group comments">
                                        <textarea required class="form-control" id="contact_us_comments" name="contact_us_comments" placeholder=""></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="row">
                                    {!! NoCaptcha::renderJs() !!}
                                    {!! NoCaptcha::display() !!}
                                </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <button type="button" name="contact_us_submit" id="contact_us_submit">
                                    <span id="spinner" style="display:none;">
                                        <img height="10" src="{{ asset('assets/img/white_loader.gif') }}" alt="Loading...">
                                        Please wait...
                                    </span>
                                    <span class="submitContactUsText">
                                      Send Message <i class="fa fa-paper-plane"></i>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <!-- Alert Message -->
                        <div class="col-md-12 alert-notification">
                            <div id="message" class="alert-msg"></div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- End Maps & Contact Form -->
        </div>
    </div>
</div>

@section('additional_js')
<script>





document.getElementById('contact_us_submit').addEventListener('click', function (e) {

  var formPage = $(".contact_div");
  var requiredFields = formPage.find('[required]');
  var isValid = true;

  function addRedBorder(field) {
    field.addClass('red-border');
  }

  // Function to remove red-border class for valid fields
  function removeRedBorder(field) {
    field.removeClass('red-border');
  }

  requiredFields.each(function () {
    var field = $(this);

    // Check if the field is disabled
    if (field.prop('disabled')) {
      return; // Skip disabled fields
    }

    var fieldValue = field.val();

    if (!fieldValue) {

      isValid = false;
      addRedBorder(field); // Add red-border class for invalid fields
    } else {
      removeRedBorder(field); // Remove red-border class for valid fields
      field.css('border', '1px solid #ccc');
    }
  });


// Check if the reCAPTCHA response is empty
const recaptchaResponse = grecaptcha.getResponse();

if  (!isValid) {
    // At least one required file input is not attached, show a SweetAlert error message

    Swal.fire({
            title: 'Error',
            text: 'All fields name labeled with an asterisk (*) is mandatory',
            icon: 'error',
            confirmButtonColor: '#182c76', // Change the button color
            confirmButtonText: 'OK', // Change the button text
        });

}else if (recaptchaResponse === '') {
    // reCAPTCHA challenge not completed; display an error message
    Swal.fire({
        title: 'Error',
        text: 'Please complete the reCAPTCHA challenge before submitting the form',
        icon: 'error',
        confirmButtonColor: '#182c76', // Change the button color
        confirmButtonText: 'OK', // Change the button text
    });

}
else {


    var submitRegBtn = document.getElementById("contact_us_submit");
    var spinner = document.getElementById("spinner");

    // Disable the button
    submitRegBtn.disabled = true;

    $(".submitContactUsText").hide();

    // Show the spinner
    spinner.style.display = "inline-block";

    const myForm = document.getElementById('contact_us_form');
    // Trigger form submission
    myForm.submit();
}

});

</script>



@endsection

@endsection
