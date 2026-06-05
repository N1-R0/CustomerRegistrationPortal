@extends('layouts.frontend')



@section('content')

<style>

fieldset {
    font-family: sans-serif;
    border: 1px solid #14245f;
    background: #faf8f8;
    border-radius: 5px;
    padding-left: 15px;
    padding-right: 15px;
    margin-top: 0.8rem;

}

fieldset legend {
    background: #14245f;
    color: #fff;
    padding: 2px 10px;
    font-size: 12px;
    border-radius: 5px;
    box-shadow: 0 0 0 5px #ddd;
    font-weight: 900;
    /* margin-left: 20px;*/
}
.form-title
{
    margin-top:20px;
    color: #b01313;
}

label{
    font-size: 13px;
    color: #14245f;
    font-weight: 700;
    margin-top:15px;
}
</style>


 <!--====================  breadcrumb area ====================-->
 <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url({{asset('frontend/assets/img/banner/contact_us.jpg')}});">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <h1>Certificate Verification </h1>
                <ul class="breadcrumb">
                    <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li class="active">Certificate Verification</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<br/>
<!--====================  End of breadcrumb area  ====================-->


  <!--====================  page content wrapper ====================-->
  <div class="page-content-wrapper section-space--inner--60">
    <div class="container">

        <div id="about" class="about-area ">
            <div class="container">

                @if(!Session::get('temp_id'))
                    @csrf
                    <div align="center" style="padding-bottom: 400px; padding-top:5px">
                        <form method="POST" action="{{ route('verify-captcha') }}">
                            @csrf
                            <div class="form-group">
                                {!! NoCaptcha::renderJs() !!}
                                {!! NoCaptcha::display() !!}
                            </div>
                            <button class="btn btn-dark effect btn-sm" type="submit">Continue</button>
                        </form>
                    </div>
                @else


                <form id="verifyCustomerCodeForm" method="POST" action="{{route('submit_verify_customer_code')}}">
                    @csrf
                    <input type="hidden" name="temp_id" value="{{ Session::get('temp_id') }}">
                    <fieldset>

                        <legend>DETAILS OF CERTIFICATE</legend>
                        <div class="form">
                            <div class="row">
                                <div style="color:#b01313" class="col-md-12">
                                    ** Every field labeled with an asterisk (*) is mandatory.
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-4">
                                    <label>Customer Code <i class="import">*</i></label>
                                    <input required class="form-control allow-name" name="c_code" id="c_code"><br/>
                                </div>
                            </div>
                        </div>
                        <div class="search-result" style="display: none" id="search-result"></div>
                    </fieldset>
                    <div style="margin-bottom:400px; margin-top:10px;" align="center">
                        <button id="submit-btn" class="btn btn-dark effect btn-sm" type="submit">Submit</button>
                    </div>
                </form>






                @endif










            </div>
        </div>
    </div>
  </div>


@endsection

@section('additional_js')

<script>
    $(document).ready(function() {
        $('#verifyCustomerCodeForm').on('submit', function(e) {
            e.preventDefault();  // Prevent the default form submission

            let formData = $(this).serialize();  // Get the form data

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),  // Form action URL
                data: formData,
                dataType: 'json',
                beforeSend: function()
                {
                       $("#submit-btn").prop("disabled",true);
                       $("#submit-btn").html('<img src="{{asset('assets/img/loading.gif')}}"> Please wait...');
                },
                success: function(response) {
                    $("#submit-btn").prop("disabled",false);
                    $("#submit-btn").html("SUBMIT");

                    let resultDiv = $('#search-result');
                    let message = '';

                    if (response.status === 'found') {
                        message = '<div class="alert alert-success">' + response.message + '</div>';
                    } else if (response.status === 'revoked') {
                        message = '<div class="alert alert-warning">' + response.message + '</div>';
                    } else if (response.status === 'not_found') {
                        message = '<div class="alert alert-danger">' + response.message + '</div>';
                    }

                    resultDiv.html(message).show();
                },
                error: function(xhr, status, error) {
                    let resultDiv = $('#search-result');
                    resultDiv.html('<div class="alert alert-danger">An error occurred. Please try again.</div>').show();
                }
            });
        });
    });
    </script>

@endsection
