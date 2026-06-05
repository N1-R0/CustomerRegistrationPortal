@extends('layouts.frontend')



@section('content')

<style>
input,textarea {
  font-size: 12px !important;   /* if that’s what you want... */
  color: #333333;    /* if that’s what you want, but it reduces legibility */
  background: white; /* always set background when you set color */
}

.select-with-arrow
{
    height:50px;
}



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
.th-header{
    color:white; background:#14245f

}
.th-header th{
    font-size: 10px !important;
}

input[type="checkbox"] {
  /* ...existing styles */
  display: grid;
  place-content: center;
  width: 20px;
  height: 20px;

}

input[type="checkbox"]::before {
  content: "";
  width: 1.5em;
  height: 1.5em;
  transform: scale(0);
  transition: 120ms transform ease-in-out;
  box-shadow: inset 1em 1em var(--form-control-color);
}

input[type="checkbox"]:checked::before {
  transform: scale(1);
}

input[type="radio"] {
  /* ...existing styles */
  display: grid;
  place-content: center;
  width: 20px;
  height: 20px;

}

input[type="radio"]::before {
  content: "";
  width: 1.5em;
  height: 1.5em;
  transform: scale(0);
  transition: 120ms transform ease-in-out;
  box-shadow: inset 1em 1em var(--form-control-color);
}

input[type="radio"]:checked::before {
  transform: scale(1);
}

.form-page2, .form-page3
{
    display: none;
}

#grad1 {
    background-color: : #9C27B0;
    background-image: linear-gradient(120deg, #FF4081, #81D4FA);
}

#msform fieldset {
  background-color: rgba(238, 238, 238, 0.5);

  background-repeat: no-repeat;
  background-position: center;
  position: relative;
}

#msform fieldset::before {
  content: "";
  background: url('{{asset("frontend/assets/img/banner/1.jpg")}}');
  opacity: 0.2;
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: -1;
}



#msform .action-button:hover, #msform .action-button:focus {
    box-shadow: 0 0 0 2px white, 0 0 0 3px #14245f;
}

/*Previous Buttons*/
#msform .action-button-previous {
    width: 100px;
    background: #616161;
    font-weight: bold;
    color: white;
    border: 0 none;
    border-radius: 0px;
    cursor: pointer;
    padding: 10px 5px;
    margin: 10px 5px;
}

#msform .action-button-previous:hover, #msform .action-button-previous:focus {
    box-shadow: 0 0 0 2px white, 0 0 0 3px #616161;
}



/*FieldSet headings*/
.fs-title {
    font-size: 25px;
    color: #2C3E50;
    margin-bottom: 10px;
    font-weight: bold;
    text-align: left;
}

/*progressbar*/
#progressbar {
    margin-bottom: 30px;
    overflow: hidden;
    color: lightgrey;
    display: flex;
    justify-content: center;
    align-items: center;
}

.import
{
    color: red;
    font-size: 16px;
    margin-top: 2px;
    position: absolute;
}

.first_checkbox
{
    display: flex;
    justify-content: center;
    align-items: center;
}

#progressbar .active {
    color: #000000;
}

#progressbar li {
    list-style-type: none;
    font-size: 12px;
    width: 100%;
    float: left;
    position: relative;
}

@media (max-width: 2439px) {
  #progressbar li {
    width: 50%; /* Adjust this value as needed */
  }

  .upload-select{
    width:60%;
  }

  #drop-zone {
     width:50%;
     height: 140px;
  }
}

@media (max-width: 1439px) {
  #progressbar li {
    width: 50%; /* Adjust this value as needed */
  }

  .upload-select{
    width:60%;
  }

  #drop-zone {
     width:50%;
     height: 140px;
  }
}

@media (max-width: 1199px) {
  #progressbar li {
    width: 50%; /* Adjust this value as needed */
  }

  .upload-select{
    width:60%;
  }

  #drop-zone {
     width:50%;
     height: 140px;
  }
}

@media (max-width: 991px) {
  #progressbar li {
    width: 50%; /* Adjust this value as needed */
  }

  .upload-select{
    width:60%;
  }

  #drop-zone {
     width:50%;
     height: 140px;
  }
}


@media (max-width: 767px) {
  #progressbar li {
    width: 50%; /* Adjust this value as needed */
  }

  .upload-select{
    width:60%;
  }

  #drop-zone {
     width:50%;
     height: 140px;
  }
}

@media (max-width: 480px) {
  #progressbar li {
    width: 28%; /* Adjust this value as needed */
  }
  .upload-select{
    width:100%;
  }

  #drop-zone {
     width:100%;
     height: 140px;
  }
}

@media (max-width: 360px) {
  #progressbar li {
    width: 30%; /* Adjust this value as needed */
  }
  .upload-select{
    width:100%;
  }

  #drop-zone {
     width:100%;
     height: 140px;
  }
}



/*Icons in the ProgressBar*/
#progressbar #company_info:before {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    content: "\f1ad";
}

#progressbar #business_owner_info:before {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    content: "\f007";
}

#progressbar #document_upload:before {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    content: "\f093";
}

#progressbar #confirm:before {
    font-family: FontAwesome;
    content: "\f00c";
}

/*ProgressBar before any progress*/
#progressbar li:before {
    width: 50px;
    height: 50px;
    line-height: 45px;
    display: block;
    font-size: 18px;
    color: #ffffff;
    background: lightgray;
    border-radius: 50%;
    margin: 0 auto 10px auto;
    padding: 2px;
}

/*ProgressBar connectors*/
#progressbar li:after {
    content: '';
    width: 100%;
    height: 2px;
    background: lightgray;
    position: absolute;
    left: 0;
    top: 25px;
    z-index: -1;
}

/*Color number of the step and the connector before it*/
#progressbar li.active:before, #progressbar li.active:after {
    background: #14245f;
}

/*Imaged Radio Buttons*/
.radio-group {
    position: relative;
    margin-bottom: 25px;
}

.radio {
    display:inline-block;
    width: 204;
    height: 104;
    border-radius: 0;
    background: lightblue;
    box-shadow: 0 2px 2px 2px rgba(0, 0, 0, 0.2);
    box-sizing: border-box;
    cursor:pointer;
    margin: 8px 2px;
}

.radio:hover {
    box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.3);
}

.radio.selected {
    box-shadow: 1px 1px 2px 2px rgba(0, 0, 0, 0.1);
}

/*Fit image in bootstrap div*/
.fit-image{
    width: 100%;
    object-fit: cover;
}

input[type=file]::file-selector-button {
  margin-right: 20px;
  border: none;
  background: #084cdf;
  padding: 10px 20px;
  border-radius: 10px;
  color: #fff;
  cursor: pointer;
  transition: background .2s ease-in-out;
}

input[type=file]::file-selector-button:hover {
  background: #0d45a5;
}

.file-preview p{
  color:#14245f;
  font-size:11px;
}
/*
.file-preview {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100px;
      height: 100px;
      background-color: #ddd;
      padding:5px;
      border-radius: 5px;
      cursor: pointer;
    }

    .fa-file-pdf-o {
      font-size: 25px;
      color:red;
    }

    .file-preview:hover {

      background: #040077;
      color:white;

    }

    .file-preview:hover p{

        color:white;

        }
*/
.remove
{
 margin-bottom:30px;
}

.remove:hover
{
    text-decoration: underline;
    font-size:16px
}

#drop-zone {
      border: 2px dashed #ccc;
      padding: 50px;
      text-align: center;
      font-size: 20px;
      margin: 20px auto;
    }

    .file-input {
      display: none !important;
    }


.red-border {
  border: 2px solid red;
}

/* Allow only numbers (exclude negative) */
.allow-number {
  /* Your styles for this class */
}

.allow-letter {
  /* Your styles for this class */
}

/* Allow only characters (exclude special characters) */
.allow-characters {
  /* Your styles for this class */
}

/* Allow email format */
.allow-email {
  /* Your styles for this class */
}

.allow-phone {
  /* Your styles for this class */
}

#doc_table tr td
{
    padding-top: 10px !important;
    padding-bottom: 10px !important;
}

#doc_table tr td label
{
    padding: 0px;
    margin-top: 0px;
}
.chosen-container-multi .chosen-choices li.search-choice .search-choice-close {

    background: url({{asset('assets/img/chosen-sprite.png')}}) -42px 1px no-repeat !important;{{""}}
}

.chosen-container {
       width: 100% !important;
}



</style>
<link href="{{asset('assets/css/chosen.min.css')}}" rel="stylesheet"/>



 <!--====================  breadcrumb area ====================-->
 <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url({{asset('frontend/assets/img/banner/slide_2.jpg')}});">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <h1>Register</h1>
                <ul class="breadcrumb">
                    <li><a href="javascript:void()"><i class="fas fa-home"></i> Home</a></li>
                    <li class="active">Register</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<br/>
<!--====================  End of breadcrumb area  ====================-->

@if(request()->has('sent'))

<div align="center">
    <br/>
    <br/>
    <div class="card mx-auto mt-5 shadow">
        <div class="card-body text-center">
            <img height="50" src="{{ asset('assets/img/success.png') }}" alt="Success Icon">
            <h5 class="card-title">Registration Successful!</h5>
            <p class="card-text">An email with your registration PIN and account login details has been sent to the provided business email address.</p>
        </div>
    </div>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
</div>

@elseif(request()->has('not_sent'))

<div align="center">
    <br/>
    <br/>
    <div class="card mx-auto mt-5 shadow">
        <div class="card-body text-center">
            <img height="50" src="{{ asset('assets/img/barred.png') }}" alt="Success Icon">
            <h5 class="card-title">Registration Failed!</h5>
            <p class="card-text">An error occurred while trying to register. Please try again later.</p>
        </div>
    </div>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
    <br/>
</div>

@else


    <!--====================  page content wrapper ====================-->
    <div class="page-content-wrapper section-space--inner--60">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li><i class="fas fa-exclamation-triangle"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @php
                       // echo Session::get('temp_id');
                    @endphp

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
                    <form id="msform" method="POST" action="{{route('submit_registration')}}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="temp_id" value="{{ Session::get('temp_id') }}">
                        <div align="center">
                        <!-- progressbar -->
                        <ul id="progressbar">
                            <li class="active" id="company_info"><strong>Company Information</strong></li>
                            <li id="business_owner_info"><strong>Business Owner Information</strong></li>
                            <li id="document_upload"><strong>Documents Uploads</strong></li>
                        </ul>
                        </div>
                        <!-- fieldsets -->


                    <div class="form-page1">
                        <div class="first_checkbox">
                            <div class="row">
                                <div style="width: 120px" class="col-sm-3 col-xs-3">
                                    <label>Distributor</label>
                                    <input required  onchange="show_distributor('div_distributor', 'distributor', 'show')" class="distributor customer-category" type="radio" value="1" name="customer_category">
                                </div>
                                <div style="width: 110px" class="col-sm-3 col-xs-3">
                                    <label>Corporate</label>
                                    <input required  onchange="show_corporate('div_corporate', 'corporate', 'show')" class="corporate customer-category" type="radio" value="2" name="customer_category">
                                </div>

                                {{-- <div style="width: 100px" class="col-sm-3 col-xs-3">
                                    <label>Traders</label>
                                    <input required  onchange="show_traders('div_oil_marketers', 'oil_marketers', 'show')" class="oil_marketers customer-category" type="radio" value="3" name="customer_category">
                                </div>
                                <div style="width: 100px" class="col-sm-3 col-xs-3">
                                    <label>Export</label>
                                    <input required  onchange="show_export('div_export', 'export', 'show')" class="export customer-category" type="radio" value="4" name="customer_category">
                                </div> --}}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div id="customer_cat_desc" style="display:none ;text-align: center; font-weight:600; color:#b01313; border:1px solid blue; border-radius:5px;">

                                </div>
                            </div>
                        </div>

                        {{-- <fieldset>
                            <legend>PARTICULARS OF THE APPLICANTS </legend>
                            <div class="row">
                                <div style="color:#b01313" class="col-md-12">
                                    ** Every field labeled with an asterisk (*) is mandatory.
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4">
                                <label>CAC Number <i class="import">*</i></label>
                                <div style="display: flex;">
                                    <input required id="company_cac_number" class="form-control" name="company_cac_number" placeholder="Enter RC/CAC" style="border-radius: 5px 0 0 5px; border-right: none;">
                                    <button class="btn btn-primary" type="button" id="verifyCacBtn" onclick="verifyCac()" style="height: 50px; border-radius: 0 5px 5px 0; margin-top: 0; padding: 0 15px;">Verify</button>
                                </div>
                                <span id="cac_feedback" style="font-size:11px; font-weight:bold;"></span>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-4">
                                    <label>Name <i class="import">*</i></label>
                                    <input required id="company_name" class="form-control allow-name" name="company_name" readonly placeholder="Auto-filled via CAC">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Tax identification Number <i class="import">*</i></label>
                                    <input required id="company_tax_number" class="form-control" name="company_tax_number" readonly placeholder="Auto-filled via CAC">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Email Address <i class="import">*</i></label>
                                    <input autocomplete="new-password" required id="company_email" class="form-control allow-email" name="company_email" placeholder="Enter Email Address">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Telephone <i class="import">*</i></label>
                                    <div class="row">
                                        <div class="col-md-3 col-xs-3 col-sm-3">
                                        <select required name="company_dial_code" style="height: 50px !important; width: 64px; border-color:#e5e5e5; border-radius:5px;">
                                            @foreach($dial_codes as $val)
                                                <option value="{{$val->dial_code}}">+{!!$val->dial_code." &nbsp;&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;".$val->description!!}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <div class="col-md-9 col-xs-9 col-sm-9">
                                        <input maxlength="13" required placeholder="" class="form-control allow-phone" name="company_tel">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Country <i class="import">*</i></label>
                                    <select autocomplete="new-password" required onchange="flag_lic_no(this.value); get_region(this.value,'company_region'); proc_doc_type(this.value)" name="company_country" class="form-control select-with-arrow">
                                        <option value=""> -- Select Country --</option>
                                        @foreach($countries as $val)
                                        <option value="{{$val->country_key}}" @if($val->country_key === 'NG') selected @endif>{{$val->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Region <i class="import">*</i></label>
                                    <select required name="company_region" id="company_region" class="form-control select-with-arrow">
                                       
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>City <i class="import">*</i></label>
                                    <input autocomplete="new-password"  required class="form-control allow-name" name="company_city">
                                </div>
                                {{-- <div class="col-lg-3 col-md-4">
                                    <label>Storage License No <i class="import sl_star">*</i></label>
                                    <input autocomplete="new-password" required class="form-control allow-special-characters" name="company_storage_lic_no" id="company_storage_lic_no">
                                </div>

                                <div class="col-lg-3 col-md-4">
                                    <label>Retail License No <i class="import rt_star">*</i></label>
                                    <input autocomplete="new-password" required class="form-control allow-special-characters" name="company_retail_no" id="company_retail_no">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>No. of Storage Facilities <i class="import">*</i></label>
                                    <input maxlength="10" autocomplete="new-password" required class="form-control allow-number" inputmode="numeric" name="company_no_of_stor">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Capacity of Storage Facilities (kiloliter) <i class="import">*</i></label>
                                    <input maxlength="10" autocomplete="new-password" required class="form-control allow-number" inputmode="numeric" name="company_capacity_of_s">
                                </div> --}}
                                {{--
                                <div class="col-lg-3 col-md-4">
                                    <label>No. of Retail Outlets <i class="import">*</i></label>
                                    <input required class="form-control allow-number" name="company_no_of_ret">
                                </div> --}}


                            {{--</div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Address <i class="import">*</i></label>
                                    <textarea required name="company_addr" class="form-control" rows="2" style="width:100%" maxlength="100"></textarea>
                                </div>
                            </div>
                            <br/>
                        </fieldset> --}}
                        <fieldset>
                            <legend>PARTICULARS OF THE APPLICANTS </legend>
                            <div class="row">
    
                            <div style="color:#b01313" class="col-md-12">
                                ** Every field labeled with an asterisk (*) is mandatory.
                            </div>

                            <div class="col-lg-3 col-md-4" style="position: relative; margin-bottom: 25px;">
                                <label>CAC Number <i class="import">*</i></label>
                                <div style="display: flex;">
                                    <input required id="company_cac_number" class="form-control" name="company_cac_number" placeholder="Enter RC/CAC" style="border-radius: 5px 0 0 5px; border-right: none; height: 50px;">
                                    <button class="btn btn-primary" type="button" id="verifyCacBtn" onclick="verifyCac()" style="height: 50px; border-radius: 0 5px 5px 0; margin-top: 0; padding: 0 15px;">Verify</button>
                                </div>
                                <span id="cac_feedback" style="font-size:11px; font-weight:bold; position: absolute; bottom: -18px; left: 15px; white-space: nowrap;"></span>
                            </div>

                            <div class="col-lg-3 col-md-4" style="margin-bottom: 25px;">
                                <label>Name <i class="import">*</i></label>
                                <input required id="company_name" class="form-control allow-name" name="company_name" readonly placeholder="Auto-filled via CAC" style="height: 50px;">
                            </div>

                            <div class="col-lg-3 col-md-4" style="margin-bottom: 25px;">
                                <label>Tax identification Number <i class="import">*</i></label>
                                <input required id="company_tax_number" class="form-control" name="company_tax_number" readonly placeholder="Auto-filled via CAC" style="height: 50px;">
                            </div>

                            <div class="col-lg-3 col-md-4" style="margin-bottom: 25px;">
                                <label>Email Address <i class="import">*</i></label>
                                <input autocomplete="new-password" required id="company_email" class="form-control allow-email" name="company_email" placeholder="Enter Email Address" style="height: 50px;">
                            </div>

                            <div class="col-lg-3 col-md-4" style="margin-bottom: 25px;">
                                <label>Telephone <i class="import">*</i></label>
                                <div class="row">
                                    <div class="col-md-4 col-xs-4 col-sm-4" style="padding-right: 0;">
                                    <select required name="company_dial_code" style="height: 50px !important; width: 100%; border-color:#e5e5e5; border-radius:5px 0 0 5px;">
                                        @foreach($dial_codes as $val)
                                            <option value="{{$val->dial_code}}">+{!!$val->dial_code." &nbsp; - &nbsp;".$val->description!!}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                    <div class="col-md-8 col-xs-8 col-sm-8" style="padding-left: 0;">
                                    <input maxlength="13" required placeholder="" id = "company_tel" class="form-control allow-phone" name="company_tel" style="height: 50px; border-radius: 0 5px 5px 0;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4" style="margin-bottom: 25px;">
                                <label>Country <i class="import">*</i></label>
                                <select autocomplete="new-password" required onchange="flag_lic_no(this.value); get_region(this.value,'company_region'); proc_doc_type(this.value)" name="company_country" class="form-control select-with-arrow" style="height: 50px;">
                                    <option value=""> -- Select Country --</option>
                                    @foreach($countries as $val)
                                    <option value="{{$val->country_key}}" @if($val->country_key === 'NG') selected @endif>{{$val->description}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-3 col-md-4" style="margin-bottom: 25px;">
                                <label>Region <i class="import">*</i></label>
                                <select required name="company_region" id="company_region" class="form-control select-with-arrow" style="height: 50px;">
                                </select>
                            </div>

                            <div class="col-lg-3 col-md-4" style="margin-bottom: 25px;">
                                <label>City <i class="import">*</i></label>
                                <input autocomplete="new-password" required class="form-control allow-name" name="company_city" style="height: 50px;">
                            </div>
                            
                        </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <label>Address <i class="import">*</i></label>
                                    <textarea required name="company_addr" class="form-control" rows="2" style="width:100%" maxlength="100"></textarea>
                                </div>
                            </div>
                            <br/>
                        </fieldset>
                        <fieldset>
                            <legend>AUTHORISED REPRESENTATIVE</legend>
                            <div class="row">
                                <div style="color:#b01313" class="col-md-12">
                                    ** Every field labeled with an asterisk (*) is mandatory.
                                </div>
                            </div>
                            <div class="row">
                                <div style="color:#0f0336" class="col-md-12">
                                    <Strong>a. AUTHORIZATION</Strong><br>
                                    <em>Authorized representative/Manager's particulars</em>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Name <i class="import">*</i></label>
                                    <input required class="form-control allow-name" name="auth_rep_name_a">
                                </div>
                                {{-- <div class="col-lg-3 col-md-4">
                                    <label>Email Address <i class="import">*</i></label>
                                    <input autocomplete="new-password" required class="form-control allow-email" name="auth_rep_email_a">
                                </div> --}}
                                <div class="col-lg-3 col-md-4">
                                    <label>Telephone <i class="import">*</i></label>
                                    <div class="row">
                                        <div class="col-md-3 col-xs-3 col-sm-3">
                                        <select required name="auth_dial_code_a" style="height: 50px !important; width: 64px; border-color:#e5e5e5; border-radius:5px;">
                                            @foreach($dial_codes as $val)
                                                <option value="{{$val->dial_code}}">+{!!$val->dial_code." &nbsp;&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;".$val->description!!}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <div class="col-md-9 col-xs-9 col-sm-9">
                                        <input maxlength="13" required placeholder="" class="form-control allow-phone" name="auth_rep_tel_a">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-12">
                                    <label>Authorized NIN/Driver License <i class="import">*</i></label>
                                    <input required class="form-control" name="auth_rep_nin_a">
                                </div>
                                <div class="col-md-12">
                                    <label>Address <i class="import">*</i></label>
                                    <textarea required name="auth_rep_addr_a" class="form-control" rows="2" style="width:100%" maxlength="100"></textarea>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-4">
                                    <label>Signature <i class="import">*</i></label>
                                    <input required type="file" name="doc_upload[17]" accept="image/*,.pdf" class="form-control", id="auth_rep_signature_a" onchange="handleFileChange(this, 'attach_auth_rep_signature_a', 'not_attach_auth_rep_signature_a', 'remove_auth_rep_signature_a', 'file_label_auth_rep_signature_a')">
                                </div>
                                <div class="col-md-4">
                                    <label>Passport <i class="import">*</i></label>
                                    <input required type="file" name="doc_upload[18]" accept="image/*,.pdf" class="form-control", id="auth_rep_passport_a" onchange="handleFileChange(this, 'attach_auth_rep_passport_a', 'not_attach_auth_rep_passport_a', 'remove_auth_rep_passport_a', 'file_label_auth_rep_passport_a')">
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div style="color:#0f0336" class="col-md-12">
                                    <Strong>b. AUTHORIZATION</Strong><br>
                                    <em>Authorized representative/Manager's particulars</em>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Name <i class="import">*</i></label>
                                    <input required class="form-control allow-name" name="auth_rep_name_b">
                                </div>
                                {{-- <div class="col-lg-3 col-md-4">
                                    <label>Email Address <i class="import">*</i></label>
                                    <input autocomplete="new-password" required class="form-control allow-email" name="auth_rep_email_b">
                                </div> --}}
                                <div class="col-lg-3 col-md-4">
                                    <label>Telephone <i class="import">*</i></label>
                                    <div class="row">
                                        <div class="col-md-3 col-xs-3 col-sm-3">
                                        <select required name="auth_dial_code_b" style="height: 50px !important; width: 64px; border-color:#e5e5e5; border-radius:5px;">
                                            @foreach($dial_codes as $val)
                                                <option value="{{$val->dial_code}}">+{!!$val->dial_code." &nbsp;&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;".$val->description!!}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <div class="col-md-9 col-xs-9 col-sm-9">
                                        <input maxlength="13" required placeholder="" class="form-control allow-phone" name="auth_rep_tel_b">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-12">
                                    <label>Authorized NIN/Driver License <i class="import">*</i></label>
                                    <input required class="form-control" name="auth_rep_nin_b">
                                </div>
                                <div class="col-md-12">
                                    <label>Address <i class="import">*</i></label>
                                    <textarea required name="auth_rep_addr_b" class="form-control" rows="2" style="width:100%" maxlength="100"></textarea>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-4">
                                    <label>Signature <i class="import">*</i></label>
                                    <input required type="file" name="doc_upload[19]" accept="image/*,.pdf" class="form-control" id="auth_rep_signature_b" onchange="handleFileChange(this, 'attach_auth_rep_signature_b', 'not_attach_auth_rep_signature_b', 'remove_auth_rep_signature_b', 'file_label_auth_rep_signature_b')">
                                </div>
                                <div class="col-md-4">
                                    <label>Passport <i class="import">*</i></label>
                                    <input required type="file" name="doc_upload[20]" accept="image/*,.pdf" class="form-control" id="auth_rep_passport_b" onchange="handleFileChange(this, 'attach_auth_rep_passport_b', 'not_attach_auth_rep_passport_b', 'remove_auth_rep_passport_b', 'file_label_auth_rep_passport_b')">
                                </div>
                            </div>
                            <br>
                            </div>
                            {{-- <div class="div_industries" style="display: none">
                            <h5 class="title form-title"><u>Industries</u></h5>
                            <div class="row">
                                <div class="col-lg-4 col-md-4">
                                    <label>No of Units / Factories      </label>
                                    <input maxlength="10" autocomplete="new-password" required disabled class="form-control div_industries_field allow-number" inputmode="numeric" name="oil_m_no_of_unit">
                                </div>
                            </div>
                            </div>

                            <div class="div_export" style="display: none">
                            <h5 class="title form-title"><u>Export</u></h5>

                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <label>Export countries</label><br/>
                                    <select disabled required data-placeholder="Begin typing a name to filter..." multiple class="chosen-select div_export_field" name="oil_m_exp_countries[]">
                                        @foreach($countries->where('country_key','<>','NG') as $val)
                                        <option value="{{ $val->country_key }}">{{ $val->description }}</option>
                                        @endforeach
                                      </select>
                                </div>
                            </div>
                            </div> --}}

                           {{--  <h5 class="form-title"><u>Storage Facilities / Estimated Weekly Requirement</u></h5>

                            <table class="my_table" border="1"  style="width:100%">
                                <thead class="th-header">
                                    <th>Product</th>
                                    <th>Tankage(KL/MT)</th>
                                    <th>Estimated Weekly Requirement(KL/MT)</th>
                                </thead>
                                <tbody>
                                    <tr style="display:none" class="pms_field_tr">
                                        <td><label>PMS</label></td>
                                        <td><input maxlength="10" required disabled class="form-control pms_field allow-number" inputmode="numeric" name="storage_fac[pms][tankage]"></td>
                                        <td><input maxlength="10" required disabled class="form-control pms_field allow-number" inputmode="numeric" name="storage_fac[pms][estimate_weekly_req]"></td>
                                    </tr>
                                    <tr style="display:none" class="ago_field_tr">
                                        <td><label>AGO</label></td>
                                        <td><input maxlength="10" required disabled class="form-control ago_field allow-number" inputmode="numeric" name="storage_fac[ago][tankage]"></td>
                                        <td><input maxlength="10" required disabled class="form-control ago_field allow-number" inputmode="numeric" name="storage_fac[ago][estimate_weekly_req]"></td>
                                    </tr>
                                    <tr style="display:none" class="jet_1_field_tr">
                                        <td><label>Jet A1</label></td>
                                        <td><input maxlength="10" required disabled class="form-control jet_1_field allow-number" inputmode="numeric" name="storage_fac[jet_1][tankage]"></td>
                                        <td><input maxlength="10" required disabled class="form-control jet_1_field allow-number" inputmode="numeric" name="storage_fac[jet_1][estimate_weekly_req]"></td>
                                    </tr>
                                    <tr style="display:none" class="kerosine_field_tr">
                                        <td><label>Kerosine</label></td>
                                        <td><input maxlength="10" required disabled class="form-control kerosine_field allow-number" inputmode="numeric" name="storage_fac[kerosine][tankage]"></td>
                                        <td><input maxlength="10" required disabled class="form-control kerosine_field allow-number" inputmode="numeric" name="storage_fac[kerosine][estimate_weekly_req]"></td>
                                    </tr>
                                    <tr style="display:none" class="lpg_field_tr">
                                        <td><label>LPG</label></td>
                                        <td><input maxlength="10" required disabled class="form-control lpg_field allow-number" inputmode="numeric" name="storage_fac[lpg][tankage]"></td>
                                        <td><input maxlength="10" required disabled class="form-control lpg_field allow-number" inputmode="numeric" name="storage_fac[lpg][estimate_weekly_req]"></td>
                                    </tr>
                                </tbody>
                            </table> --}}
                            <br/>
                        </fieldset>
                    </div>

                    <div class="form-page2">
                        <fieldset>
                            <legend>BUSINESS OWNER /PROPRIETOR/MANAGING DIRECTORS INFORMATION</legend>
                            <div class="row">
                                <div style="color:#b01313" class="col-md-12">
                                    ** Every field labeled with an asterisk (*) is mandatory.<br>
                                   </div>
                                 <div style="color:#b01313" class="col-md-12">
                                    ** Please be aware that the information provided for the authorized representative will be utilized to establish a user account on our platform
                                </div>
                                <br/>
                                <div style="color:#0f0336" class="col-md-12">
                                   <strong><em>I/we hereby confirm that our representative/manager whose passport photograph is affixed above, is authorised to transact business on our/my behalf with Dangote Cement Plc.</em></strong>
                                </div>
                            </div>  
                            <div class="row">
                                <div class="col-lg-3 col-md-4">
                                    <label>Name <i class="import">*</i></label>
                                    <input  required class="form-control allow-name" name="b_owner_fullname">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Email Address <i class="import">*</i></label>
                                    <input autocomplete="new-password" required class="form-control allow-email" name="b_owner_email">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Telephone <i class="import">*</i></label>
                                    <div class="row">
                                        <div class="col-md-3 col-xs-3 col-sm-3">
                                        <select required name="b_owner_dial_code" style="height: 50px !important; width: 64px; border-color:#e5e5e5; border-radius:5px;">
                                            @foreach($dial_codes as $val)
                                                <option value="{{$val->dial_code}}">+{!!$val->dial_code." &nbsp;&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;".$val->description!!}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <div class="col-md-9 col-xs-9 col-sm-9">
                                        <input maxlength="13" required placeholder="" class="form-control allow-phone" name="b_owner_phone">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Birthday <i class="import">*</i></label>
                                    <input type="date" required class="form-control" name="b_owner_birthday">
                                </div>

                                {{-- <div class="col-lg-3 col-md-4">
                                    <label>Country <i class="import">*</i></label>
                                    <select autocomplete="new-password" required onchange="get_identity((this.value =='NG'?'b_owner_nin':'b_passport_no'), (this.value !='NG'?'b_owner_nin':'b_passport_no')); get_region(this.value,'b_owner_region');" name="b_owner_country" class="form-control select-with-arrow">
                                        <option value=""> -- Select Country --</option>
                                        @foreach($countries as $val)
                                        <option value="{{$val->country_key}}">{{$val->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Region <i class="import">*</i></label>
                                    <select required name="b_owner_region" id="b_owner_region" class="form-control select-with-arrow">

                                    </select>
                                </div>
                                <div style="display:none" class="col-lg-3 col-md-4 b_owner_nin_div">
                                    <label>NIN <i class="import">*</i></label>
                                    <input maxlength="11" autocomplete="new-password" disabled required class="form-control b_owner_nin allow-number" inputmode="numeric" name="b_owner_nin">
                                </div>
                                <div style="display:none" class="col-lg-3 col-md-4 b_passport_no_div">
                                    <label>Int. Passport No. <i class="import">*</i></label>
                                    <input maxlength="11" autocomplete="new-password" disabled required class="form-control b_passport_no allow-characters" name="b_passport_no">
                                </div>
                                <div style="display:none" class="col-lg-3 col-md-4 b_passport_no_div">
                                    <label>Int. Passport Expiry Date. <i class="import">*</i></label>
                                    <input disabled required class="form-control b_passport_no expirationDate" name="b_passport_expiry_date">
                                </div> --}}

                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Address <i class="import">*</i></label>
                                    <textarea required name="b_owner_addr" class="form-control" rows="2" style="width:100%" maxlength="100"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div style="color:#0f0336" class="col-md-12">
                                        <strong><em>I hereby certify that the information provided on this form is correct and accurate</em></strong>
                                    </div>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-4">
                                    <label>Signature <i class="import">*</i></label>
                                    <input required type="file" name="doc_upload[21]" accept="image/*,.pdf" class="form-control", id="b_owner_signature" onchange="handleFileChange(this, 'attach_b_owner_signature', 'not_attach_b_owner_signature', 'remove_b_owner_signature', 'file_label_b_owner_signature')">
                                </div>
                                <div class="col-md-4">
                                    <label>Passport <i class="import">*</i></label>
                                    <input required type="file" name="doc_upload[22]" accept="image/*,.pdf" class="form-control", id="b_owner_passport" onchange="handleFileChange(this, 'attach_b_owner_passport', 'not_attach_b_owner_passport', 'remove_b_owner_passport', 'file_label_b_owner_passport')">
                                </div>
                            </div>
                            <br/>
                        </div>
                        <br/>
                        </fieldset>
                        {{-- <fieldset>
                            <legend>AUTHORISED REPRESENTATIVE/ MANGER’S PARTICULARS </legend>
                            <div class="row">
                                <div style="color:#b01313" class="col-md-12">
                                    ** Every field labeled with an asterisk (*) is mandatory.
                                </div>
                                <div style="color:#b01313" class="col-md-12">
                                    ** Please be aware that the information provided for the authorized representative will be utilized to establish a user account on our platform
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-4">
                                    <label>First Name <i class="import">*</i></label>
                                    <input required class="form-control allow-letter" name="auth_rep_firstname">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Last Name <i class="import">*</i></label>
                                    <input required class="form-control allow-letter" name="auth_rep_lastname">
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Email Address <i class="import">*</i></label>
                                    <input autocomplete="new-password" required class="form-control allow-email" id="auth_rep_email" name="auth_rep_email">
                                    <span style="font-size:11px; position:absolute" class="user_feedback"></span>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Telephone <i class="import">*</i></label>
                                    <div class="row">
                                        <div class="col-md-3 col-xs-3 col-sm-3">
                                        <select required name="auth_dial_code" style="height: 50px !important; width: 64px; border-color:#e5e5e5; border-radius:5px;">
                                            @foreach($dial_codes as $val)
                                                <option value="{{$val->dial_code}}">+{!!$val->dial_code." &nbsp;&nbsp;&nbsp;&nbsp; - &nbsp;&nbsp;".$val->description!!}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <div class="col-md-9 col-xs-9 col-sm-9">
                                        <input maxlength="13" required placeholder="" class="form-control allow-phone" name="auth_rep_telephone">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4">
                                    <label>Country <i class="import">*</i></label>
                                    <select autocomplete="new-password" name="auth_rep_country" required onchange="get_identity((this.value =='NG'?'auth_rep_nin':'auth_passport_no'), (this.value !='NG'?'auth_rep_nin':'auth_passport_no')); get_region(this.value,'auth_rep_region')" class="form-control select-with-arrow">
                                        <option value=""> -- Select Country --</option>
                                        @foreach($countries as $val)
                                        <option value="{{$val->country_key}}">{{$val->description}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>Region <i class="import">*</i></label>
                                    <select required name="auth_rep_region" id="auth_rep_region" class="form-control select-with-arrow">

                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <label>City <i class="import">*</i></label>
                                    <input required class="form-control" name="auth_city">
                                </div>

                                <div style="display:none" class="col-lg-3 col-md-4 auth_rep_nin_div">
                                    <label>NIN <i class="import">*</i></label>
                                    <input maxlength="11" autocomplete="new-password" disabled required class="form-control auth_rep_nin allow-number" inputmode="numeric" name="auth_rep_nin">
                                </div>

                                <div style="display:none" style="display:none" class="col-lg-3 col-md-4 auth_passport_no_div">
                                    <label>Int. Passport No. <i class="import">*</i></label>
                                    <input maxlength="11" autocomplete="new-password" disabled required class="form-control auth_passport_no allow-characters" name="auth_passport_no">
                                </div>
                                <div style="display:none" style="display:none" class="col-lg-3 col-md-4 auth_passport_no_div">
                                    <label>Int. Passport Expiry Date. <i class="import">*</i></label>
                                    <input disabled required class="form-control auth_passport_no expirationDate" name="auth_passport_expiry_date">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Address <i class="import">*</i></label>
                                    <textarea required name="auth_rep_addr" class="form-control" rows="2" style="width:100%"></textarea>
                                </div>
                            </div>
                            <br/>
                        </fieldset> --}}
                    </div>

                    <div class="form-page3">

                        <div class="row">
                            <div class="col-md-12">
                                <fieldset>
                                    <legend>Document List </legend>

                                <div class="row">
                                    <div style="color:#b01313" class="col-md-12">
                                        ** Every field labeled with an asterisk (*) is mandatory.
                                    </div>
                                </div>
                                <div id="document_table_list_div"  style="border: 1px solid rgb(244, 239, 239); padding-left:10px;">
                                    <table id="doc_table" class="table">
                                        <tr class="table_row">
                                            <td>{{--<i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i>--}}</td>
                                            <td>1. </td>
                                            <td>CAC Registration <i class="import required_upload_element">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_cac"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_cac"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input name="doc_upload[1]" class="file-input required_upload_file" accept=".pdf" type="file" id="cac_reg" onchange="handleFileChange(this, 'attach_cac', 'not_attach_cac', 'remove_cac_reg', 'file_label_cac')">
                                                <label for="cac_reg" id="file_label_cac">Choose a file</label>
                                                <a class="text-danger remove_cac_reg" href="javascript:void()" style="display:none" onclick="resetFileInput('cac_reg', 'remove_cac_reg', 'file_label_cac','not_attach_cac','attach_cac')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr>
                                        {{-- <tr class="table_row">
                                            <td><i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i></td>
                                            <td>2. </td>
                                            <td>Operational license <i class="import required_upload_element">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_op_lic"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_op_lic"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input name="doc_upload[2]" class="file-input required_upload_file" accept=".pdf" type="file" id="operational_license" onchange="handleFileChange(this, 'attach_op_lic', 'not_attach_op_lic', 'remove_operational_license', 'file_label_op_lic')">
                                                <label for="operational_license" id="file_label_op_lic">Choose a file</label>
                                                <a class="text-danger remove_operational_license" href="javascript:void()" style="display:none" onclick="resetFileInput('operational_license', 'remove_operational_license', 'file_label_op_lic', 'not_attach_op_lic', 'attach_op_lic')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr> --}}
                                        {{-- <tr class="table_row">
                                            <td><i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i></td>
                                            <td>3. </td>
                                            <td>Bank reference letter <i class="import required_upload_element">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_ref"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_bank_ref"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input name="doc_upload[3]" class="file-input required_upload_file" accept=".pdf" type="file" id="bank_reference" onchange="handleFileChange(this, 'attach_ref', 'not_attach_bank_ref', 'remove_bank_reference', 'file_label_ref')">
                                                <label for="bank_reference" id="file_label_ref">Choose a file</label>
                                                <a class="text-danger remove_bank_reference" href="javascript:void()" style="display:none" onclick="resetFileInput('bank_reference', 'remove_bank_reference', 'file_label_ref', 'not_attach_bank_ref', 'attach_ref')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr> --}}
                                        {{-- <tr class="table_row">
                                            <td><i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i></td>
                                            <td>4. </td>
                                            <td>List of company directors <i class="import">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_dir_list"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_dir_list"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input required name="doc_upload[4]" class="file-input " accept=".pdf" type="file" id="list_of_company" onchange="handleFileChange(this, 'attach_dir_list', 'not_attach_dir_list', 'remove_list_of_company', 'file_label_dir_list')">
                                                <label for="list_of_company" id="file_label_dir_list">Choose a file</label>
                                                <a class="text-danger remove_list_of_company" href="javascript:void()" style="display:none" onclick="resetFileInput('list_of_company', 'remove_list_of_company', 'file_label_dir_list', 'not_attach_dir_list', 'attach_dir_list')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr> --}}
                                        <tr class="table_row">
                                            <td>{{--<i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i>--}}</td>
                                            <td>2. </td>
                                            <td>Business owner identification (NIN/Driving license/Int. Passport) <i class="import">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_bis_owner"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_owner"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input required name="doc_upload[5]" class="file-input" accept=".pdf" type="file" id="international_passport" onchange="handleFileChange(this, 'attach_bis_owner', 'not_attach_owner', 'remove_international_passport', 'file_label_bis_owner')">
                                                <label for="international_passport" id="file_label_bis_owner">Choose a file</label>
                                                <a class="text-danger remove_international_passport" href="javascript:void()" style="display:none" onclick="resetFileInput('international_passport', 'remove_international_passport', 'file_label_bis_owner', 'not_attach_owner', 'attach_bis_owner')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr>
                                        {{-- <tr class="table_row">
                                            <td><i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i></td>
                                            <td>6. </td>
                                            <td>Audited accounts for 3 years <i class="import required_upload_element">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_aud_acct"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_aud_acct"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input name="doc_upload[6]" class="file-input required_upload_file" accept=".pdf" type="file" id="audited_account_for_3_years" onchange="handleFileChange(this, 'attach_aud_acct', 'not_attach_aud_acct', 'remove_audited_account_for_3_years', 'file_label_aud_acct')">
                                                <label for="audited_account_for_3_years" id="file_label_aud_acct">Choose a file</label>
                                                <a class="text-danger remove_audited_account_for_3_years" href="javascript:void()" style="display:none" onclick="resetFileInput('audited_account_for_3_years', 'remove_audited_account_for_3_years', 'file_label_aud_acct', 'not_attach_aud_acct', 'attach_aud_acct')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr> --}}
                                        <tr class="table_row">
                                            <td>{{--<i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i>--}}</td>
                                            <td>3. </td>
                                            <td>Authorization representative A identification (NIN/Driving license/Int. Passport) <i class="import ">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_auth_id"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_auth_id"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input required name="doc_upload[7]" class="file-input " accept=".pdf" type="file" id="authorization_representation" onchange="handleFileChange(this, 'attach_auth_id', 'not_attach_auth_id', 'remove_authorization_representation', 'file_label_auth_id')">
                                                <label for="authorization_representation" id="file_label_auth_id">Choose a file</label>
                                                <a class="text-danger remove_authorization_representation" href="javascript:void()" style="display:none" onclick="resetFileInput('authorization_representation', 'remove_authorization_representation', 'file_label_auth_id', 'not_attach_auth_id', 'attach_auth_id')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr>
                                        <tr class="table_row">
                                            <td>{{--<i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i>--}}</td>
                                            <td>4. </td>
                                            <td>Authorization representative B identification (NIN/Driving license/Int. Passport) <i class="import ">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_auth_b_id"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_auth_b_id"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input required name="doc_upload[16]" class="file-input " accept=".pdf" type="file" id="authorization_representation_b" onchange="handleFileChange(this, 'attach_auth_b_id', 'not_attach_auth_b_id', 'remove_authorization_representation_b', 'file_label_auth_b_id')">
                                                <label for="authorization_representation_b" id="file_label_auth_b_id">Choose a file</label>
                                                <a class="text-danger remove_authorization_representation_b" href="javascript:void()" style="display:none" onclick="resetFileInput('authorization_representation_b', 'remove_authorization_representation_b', 'file_label_auth_b_id', 'not_attach_auth_b_id', 'attach_auth_b_id')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr>
                                        <tr class="table_row">
                                            <td>{{--<i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i>--}}</td>
                                            <td>5. </td>
                                            <td>Tax clearance <i class="import required_upload_element">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_tax_c"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_tax_c"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input name="doc_upload[8]" class="file-input required_upload_file" accept=".pdf" type="file" id="tax_clearance" onchange="handleFileChange(this, 'attach_tax_c', 'not_attach_tax_c', 'remove_tax_clearance', 'file_label_tax_c')">
                                                <label for="tax_clearance" id="file_label_tax_c">Choose a file</label>
                                                <a class="text-danger remove_tax_clearance" href="javascript:void()" style="display:none" onclick="resetFileInput('tax_clearance', 'remove_tax_clearance', 'file_label_tax_c', 'not_attach_tax_c', 'attach_tax_c')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr>
                                        <tr class="table_row">
                                            <td>{{--<i onclick="removeThisRow(this)" class="fa fa-trash text-danger"></i>--}}</td>
                                            <td>6. </td>
                                            <td>TIN <i class="import required_upload_element">*</i></td>
                                            <td>
                                                <span style="display: none" id="attach_tin"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                                                <span id="not_attach_tin"> <img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                                            </td>
                                            <td>
                                                <input name="doc_upload[9]" class="file-input required_upload_file" accept=".pdf" type="file" id="tin" onchange="handleFileChange(this, 'attach_tin', 'not_attach_tin', 'remove_tin', 'file_label_tin')">
                                                <label for="tin" id="file_label_tin">Choose a file</label>
                                                <a class="text-danger remove_tin" href="javascript:void()" style="display:none" onclick="resetFileInput('tin', 'remove_tin', 'file_label_tin', 'not_attach_tin', 'attach_tin')"><i class="fa fa-trash"></i> Remove</a>
                                            </td>
                                        </tr>
                                    </table>

                                    <hr>
                                    <div align="center">
                                       <br/>
                                       <br/>
                                       <br/>
                                         <a id="open-popup" class="btn btn-primary"><i class="fa fa-plus"></i> Add Other Documents</a>
                                         <br/>
                                         <br/>
                                         <br/>


                                         <div class="row">
                                            <div class="col-md-1"><input type="checkbox" id="term_of_use"></div>
                                            <div style="padding-top: 16px;text-align:left;" class="col-md-11">I acknowledge that I have read and agree to the <a target="_blank" href="{{route('terms_of_use')}}">Terms of Use.</a></div>
                                          </div>

                                    </div>

                                    <div>
                                         <div style="color:red; background:white; border-radius:10px; padding:20px">
                                            <h3>Disclaimer</h3>

                                        <p>This Customer Application Form is the exclusive property of Dangote Cement Plc. Our organization accepts no liability for the dissemination of information provided on this form or for any consequences of any actions taken basis of the information provided.</p>
                                        <p>Prospective customers should note that any information provided on The Form will be subjected to futher rigorous checks and the results of which may lead to the withdrawal of distributorship rights previously conferred upon the initial background check.</p>
                                        <p>Please be informed that the completion of The Form does not create a contractual obligation on either party.</p>

                                         </div>
                                    </div>

                                </div>
                                </fieldset>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <br/>
                    <div align="center">
                        <a style="display: none" id="prevBtn" href="javascript:goPrev()"  class="btn btn-dark effect btn-sm">Previous</a>

                        <a id="nextBtn" href="javascript:goNext()"  class="btn btn-dark effect btn-sm">Next</a>

                        <button style="display: none; " id="regSubmitBtn" type="button"  class="btn btn-dark effect btn-sm">
                            <span id="spinner" style="display:none;">
                                <img height="10" src="{{ asset('assets/img/white_loader.gif') }}" alt="Loading...">
                                Please wait...
                            </span>
                            <span class="regSubmitBtnText">Submit</span>
                        </button>
                    </div>
                    <br/>
                </form>




                @endif
                </div>
            </div>
        </div>
    </div>
@endif

@section('additional_js')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>



<script src="{{asset('assets/js/chosen.jquery.min.js')}}"></script>

<script>





let totalFileSize = 0;
function handleFileChange(input, attachSpanId, notAttachSpanId, removeLinkClass, fileLabelId) {
    const fileInput = input;
    const files = fileInput.files; // Get the selected files

    // Calculate the total file size in bytes

    for (let i = 0; i < files.length; i++) {
        totalFileSize += files[i].size;
    }


    // Check if the total file size exceeds 5MB (5 * 1024 * 1024 bytes)
    if (totalFileSize > 5 * 1024 * 1024) {
        // Display a SweetAlert notification for exceeding file size
        Swal.fire({
            icon: 'error',
            title: 'File Size Exceeded',
            text: 'Total file size should not exceed 5MB',
            confirmButtonText: 'OK',
            confirmButtonColor: '#182c76', // Change the button color
        });

        for (let i = 0; i < files.length; i++) {
           totalFileSize -= files[i].size;
        }

        // Clear the file input
        fileInput.value = '';
        return; // Exit the function
    }

    const fileName = fileInput.value;
    const fileExtension = fileName.split('.').pop().toLowerCase();

    if (fileExtension === 'pdf' || ['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(fileExtension)) {
        // Valid file is selected, show the "Remove" link
        const removeLink = fileInput.parentElement.querySelector(`.${removeLinkClass}`);
        removeLink.style.display = 'inline';

        // Hide the "Not Attached" span and show the "Attached" span
        document.getElementById(notAttachSpanId).style.display = 'none';
        document.getElementById(attachSpanId).style.display = 'inline';

        // Hide the label for the file input
        document.getElementById(fileLabelId).style.display = 'none';
    } else {
        // File is not valid, display a SweetAlert notification
        Swal.fire({
            icon: 'error',
            title: 'Invalid File',
            text: 'Please select a PDF or image file',
            confirmButtonText: 'OK',
            confirmButtonColor: '#182c76', // Change the button color
        });

        // Clear the file input
        fileInput.value = '';
    }
}



        // Function to reset file input and hide the "Remove" link
        function resetFileInput(inputId, removeLinkClass,fileLabelId, notAttachSpanId, attachSpanId) {

            const fileInput = document.getElementById(inputId);
             // Subtract the size of the removed file(s)
            const files = fileInput.files;
            for (let i = 0; i < files.length; i++) {
                totalFileSize -= files[i].size;
            }



            fileInput.value = ''; // Reset the file input
            fileInput.style.display = 'inline'; // Show the file input
            const removeLink = fileInput.parentElement.querySelector(`.${removeLinkClass}`);
            removeLink.style.display = 'none'; // Hide the "Remove" link
            // Show the label for the file input
            document.getElementById(fileLabelId).style.display = 'inline';
            document.getElementById(notAttachSpanId).style.display = 'inline';
            document.getElementById(attachSpanId).style.display = 'none';
        }

        // Add a click event listener to your button

    const tableBody = document.querySelector('#doc_table tbody');


document.getElementById('open-popup').addEventListener('click', function () {
    // Show the SweetAlert popup with an input field
    Swal.fire({
        title: 'Enter Document Name',
        input: 'text',
        inputAttributes: {
            required: 'true' // Make the input field required
        },
        showCancelButton: true,
        confirmButtonText: 'Add to List',
        confirmButtonColor: '#182c76', // Change the button color
        cancelButtonText: 'Cancel',
        preConfirm: (documentName) => {
            // Validate the input here (e.g., check if it's not empty)
            if (!documentName) {
                Swal.showValidationMessage('Document name is required');
            } else {
                var count_row = document.querySelectorAll('.table_row').length + 1;

                // Replace spaces with underscores in the document name
                const sanitizedDocumentName = documentName.replace(/ /g, '_');

                // Create a new table row for the added document
                const newRow = document.createElement('tr');
                newRow.className = 'table_row';
                newRow.innerHTML = `
                    <td><i onclick="removeThisRow(this)" class="fa fa-times-circle text-danger"></i></td>
                    <td>${count_row}.</td>
                    <td>${sanitizedDocumentName} <i class="import">*</i></td>
                    <td>
                        <span style="display: none" id="attach_${sanitizedDocumentName}"><img height="18" src="{{asset('assets/img/success_doc_upload.png')}}"> Attached</span>
                        <span id="not_attach_${sanitizedDocumentName}"><img height="20" src="{{asset('assets/img/barred.png')}}"> Not Attached</span>
                    </td>
                    <td>
                        <input name="other_doc[${sanitizedDocumentName}]" required class="file-input" accept=".pdf" type="file" id="${sanitizedDocumentName}" onchange="handleFileChange(this, 'attach_${sanitizedDocumentName}', 'not_attach_${sanitizedDocumentName}', 'remove_${sanitizedDocumentName}', 'label_${sanitizedDocumentName}')">
                        <label for="${sanitizedDocumentName}" id="label_${sanitizedDocumentName}">Choose a file</label>
                        <a style="display:none" class="text-danger remove_${sanitizedDocumentName}" href="javascript:void()" onclick="resetFileInput('${sanitizedDocumentName}', 'remove_${sanitizedDocumentName}', 'label_${sanitizedDocumentName}', 'not_attach_${sanitizedDocumentName}', 'attach_${sanitizedDocumentName}')"><i class="fa fa-trash"></i> Remove</a>
                    </td>
                `;

               // Find the tbody element within the doc_table
               const tableBody = document.querySelector('#doc_table tbody');

                // Append the new row to the tbody
                tableBody.appendChild(newRow);
            }
        }
    }).then((result) => {
        // Handle the result, e.g., send the documentName to the server
        if (result.isConfirmed) {
            const documentName = result.value;
            // Send the documentName to the server or perform any other actions here
            console.log('Document Name:', documentName);
        }
    });
});




        // Function to remove a table row
        function removeThisRow(iconElement) {
            // Find the parent row of the clicked trash icon
            const row = iconElement.closest('tr');

            // Remove the row from the table
            if (row) {
                row.remove();
            }
        }


var email_avail = true;  // Start as true, only block if email check finds it exists
//var document_attached = false;

function get_identity(classNameAllow, classNameBlock)
{

   $("."+classNameAllow +"_div").show();
   $("."+classNameAllow).prop("disabled", false);

   $("."+classNameBlock +"_div").hide();
   $("."+classNameBlock).prop("disabled", true);


}



function proc_tankage(element, field_class) {
    if ($(element).is(":checked")) {
        $("." + field_class).prop("disabled", false);
        $("." + field_class).prop("required", true);
        $("." + field_class+"_tr").show();
    } else {
        $("." + field_class).prop("disabled", true);
        $("." + field_class).prop("required", false);
        $("." + field_class).val("");
        $("." + field_class+"_tr").hide();
    }
}

function proc_doc_type(value)
{

   if(value != "NG")
   {

      $(".required_upload_element").hide();
      $(".required_upload_file").prop("required", false);
   }else
   {

        const elements = document.getElementsByClassName('required_upload_element');

        // Loop through the elements and set their display property to 'inline'
        for (let i = 0; i < elements.length; i++) {
            elements[i].style.display = 'inline';
        }
      $(".required_upload_file").prop("required", true);
   }
}

/*function flag_lic_no(country)
{
    if (country == "NG")
    {

        $("#company_storage_lic_no").prop('required',true);
        $("#company_retail_no").prop('required',true);
        $(".rt_star").css('display', 'inline');
        $(".sl_star").css('display', 'inline');

    }else
    {
        $("#company_storage_lic_no").prop('required',false);
        $("#company_retail_no").prop('required',false);
        $(".rt_star").hide();
        $(".sl_star").hide();
    }
}*/

 function get_region(country, region_id)
 {
    $.ajax({

            type: "POST", // You can use GET or POST based on your PHP script
            url: "{{route('get_region_by_country_id')}}", // Replace with your PHP URL
            data: { country: country, _token : "{{csrf_token()}}" }, // Send the country ID as a POST parameter
            success: function(response) {


                $("#"+region_id).html(response); // Display the response from the PHP script
            },
            error: function(xhr, status, error) {
                console.error("AJAX request failed:", status, error);
            }
        });
 }

 // Load Nigeria regions on page load
 $(document).ready(function() {
    get_region('NG', 'company_region');
 });



 function show_this(divClass, checkbox_class, action) {
    if (action === 'show') {
        $("." + divClass).show();
        $("." + divClass + "_field").prop("disabled", false);
        $("." + divClass + "_field").val("");
    } else if (action === 'hide') {
            $("." + divClass).hide();
            $("." + divClass + "_field").prop("disabled", true);
            $("." + divClass + "_field").val("");

    }
}



/* 

function show_industries(divClass, checkbox_class, action) {
    show_this(divClass, checkbox_class, action);
    show_this('div_oil_marketers', 'oil_marketers', 'hide');
    show_this('div_export', 'export', 'hide');

    $("#customer_cat_desc").html('Entities procuring Petroleum Products for use in Industrial Applications');
    $("#customer_cat_desc").show('fast');

}


function show_traders(divClass, checkbox_class, action) {
    show_this(divClass, checkbox_class, action);
    show_this('div_industries', 'industries', 'hide');
    show_this('div_export', 'export', 'hide');
    $("#customer_cat_desc").html('Entities procuring on behalf of small Industries and trading in smaller quantities.');
    $("#customer_cat_desc").show('fast');

}

function show_oil_marketers(divClass, checkbox_class, action) {
    show_this(divClass, checkbox_class, action);
    show_this('div_industries', 'industries', 'hide');
    show_this('div_export', 'export', 'hide');
    $("#customer_cat_desc").html('Entities Procuring Petroleum Products to cater to the Retail Outlets & Industries across the country');
    $("#customer_cat_desc").show('fast');

}

function show_export(divClass, checkbox_class, action) {
    show_this(divClass, checkbox_class, action);
    show_this('div_industries', 'industries', 'hide');
    show_this('div_oil_marketers', 'oil_marketers', 'hide');

    $("#customer_cat_desc").html('Entities procuring Petroleum Products for Exporting to outside Nigeria.');
    $("#customer_cat_desc").show('fast');

    $(".chosen-select").chosen({
    no_results_text: "Oops, nothing found!"
    });

} */




    var page = 1;

    function goNext()
    {

        // Validate the current step before proceeding
        if (!validateStep(page)) {
            Swal.fire({
                title: 'Error',
                text: 'All the fields marked in red are required',
                icon: 'error',
                confirmButtonColor: '#182c76', // Change the button color
                confirmButtonText: 'OK', // Change the button text
            });

           return;
        }

        $(".form-page"+page).hide();

        if(page !=3)
        page += 1;

        if(page > 1)
        {
            $("#prevBtn").show();
            $("#regSubmitBtn").hide();
        }

        if(page ==2)
        {
            $("#business_owner_info").addClass("active");
            $(".form-page1").hide();
            $(".form-page2").show();
            $(".form-page3").hide();
            $("#nextBtn").show();
            $("#regSubmitBtn").hide();



        }


        if(page ==3)
        {
            $("#document_upload").addClass("active");
            $(".form-page1").hide();
            $(".form-page2").hide();
            $(".form-page3").show();
            $("#nextBtn").hide();
            $("#regSubmitBtn").show();

        }

    }

    function goPrev()
    {
        if(page >1)
        page -= 1;
        if(page ==1)
        {
            $("#document_upload").removeClass("active");
            $("#business_owner_info").removeClass("active");
            $(".form-page1").show();
            $(".form-page2").hide();
            $(".form-page3").hide();
            $("#regSubmitBtn").hide();
            $("#prevBtn").hide();
        }

        if(page ==2)
        {
            $("#document_upload").removeClass("active");
            $(".form-page1").hide();
            $(".form-page2").show();
            $(".form-page3").hide();
            $("#nextBtn").show();
            $("#regSubmitBtn").hide();
        }
    }

// Get all checkbox buttons with the class "customer-category"
var customerCategoryCheckbox = document.querySelectorAll('.check_product');

// Define a function to remove the red border
function removeRedBorderCheck() {

  var checkboxGroup = $('.check_product');
  var checkedCheckboxes = checkboxGroup.filter(':checked');

  if (checkboxGroup.length > 0 && checkedCheckboxes.length === 0) {

  }else{
    checkboxGroup.closest('.row').css('border', 'none');
  }
}

// Attach click event listener to all radio buttons with class "customer-category"
customerCategoryCheckbox.forEach(function (checkbox) {
    checkbox.addEventListener('click', removeRedBorderCheck);
});


// Get all radio buttons with the class "customer-category"
var customerCategoryRadios = document.querySelectorAll('.customer-category');

// Define a function to remove the red border and set it to blue
function removeRedBorder() {
    $("input[name='customer_category']").css('outline', 'none');

}
// Attach click event listener to all radio buttons with class "customer-category"
customerCategoryRadios.forEach(function (radio) {
  radio.addEventListener('click', removeRedBorder);
});



// Get all elements with the [required] attribute
var requiredFields = document.querySelectorAll('[required]');

// Define a function to handle the focus event
function handleFocus() {
  this.style.border = '1px solid #ccc';
  this.classList.remove('red-border'); // Remove the red-border class on focus
}

// Define a function to handle the blur event
function handleBlur() {
  var fieldValue = this.value.trim();

  if (!fieldValue) {
    this.style.border = '2px solid red';
    this.classList.add('red-border'); // Add the red-border class on blur
  }
}

// Attach focus and blur event listeners to each required field
requiredFields.forEach(function (field) {
  field.addEventListener('focus', handleFocus);
  field.addEventListener('blur', handleBlur);
});

// Function to validate a step
function validateStep(step) {
  var formPage = $(".form-page" + step);
  var requiredFields = formPage.find('[required]');
  var isValid = true;

  // Function to add red-border class for invalid fields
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

    if (field.is(':radio') && field.attr('name') === 'customer_category') {
      var selectedRadio = $("input[name='customer_category']:checked");

      if (selectedRadio.length === 0) {
        isValid = false;
        // Add an error message or styling for radio buttons here
        // For example, you can highlight the radio group as invalid
        $("input[name='customer_category']").css('outline', '2px solid red');
      } else {
        $("input[name='customer_category']").css('outline', 'none');
      }
    } else if (!fieldValue) {
      isValid = false;
      addRedBorder(field); // Add red-border class for invalid fields
    } else {
      removeRedBorder(field); // Remove red-border class for valid fields
      field.css('border', '1px solid #ccc');
    }
  });

  // Check if at least one checkbox in the group is checked
  var checkboxGroup = formPage.find('.check_product');
  var checkedCheckboxes = checkboxGroup.filter(':checked');

  if (checkboxGroup.length > 0 && checkedCheckboxes.length === 0) {
    isValid = false;
    // Add an error message or styling for the checkbox group here
    // For example, you can highlight the group as invalid
    checkboxGroup.closest('.row').css('border', '2px solid red');
  } else {
    checkboxGroup.closest('.row').css('border', 'none');
  }

  return isValid;
}



// Function to restrict input based on CSS class
function restrictInputByClass(className) {
  const elements = document.querySelectorAll(`.${className}`);

  elements.forEach((element) => {
    element.addEventListener('input', function (event) {
      const inputValue = event.target.value;

      if (element.classList.contains('allow-number')) {
        // Allow only numbers (exclude negative)
        event.target.value = inputValue.replace(/[^0-9-]/g, '');

        // Ensure the value is not negative
        if (event.target.value.startsWith('-')) {
          event.target.value = event.target.value.substr(1);
        }
      } else if (element.classList.contains('allow-characters')) {
        // Allow only characters (exclude special characters)
        event.target.value = inputValue.replace(/[^A-Za-z0-9]/g, '');
      }else if (element.classList.contains('allow-special-characters')) {
        // Allow only characters (exclude special characters)
        event.target.value = inputValue.replace(/[^A-Za-z0-9/]/g, '');
      } else if (element.classList.contains('allow-email')) {
        // Allow valid email format (a-z, 0-9, and .)
        //const validEmailPattern = /^[A-Za-z0-9.@]+$/;
        const validEmailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

        if (!validEmailPattern.test(event.target.value)) {
          // Clear the input value if it's not a valid email
          //event.target.value = '';
          element.style.borderColor = 'red';
          element.style.border = '2px solid red';
        }else
        {
            element.style.borderColor = '#ccc';
        }
      } else if (element.classList.contains('allow-letter')) {
        // Allow only letters (exclude special characters and numbers)
        event.target.value = inputValue.replace(/[^A-Za-z]/g, '');
      } else if (element.classList.contains('allow-phone')) {
        // Allow only a plus sign and numbers
        event.target.value = inputValue.replace(/[^+0-9]/g, '');
      } else if (element.classList.contains('allow-name')) {
        // Allow alphanumeric characters and spaces
        event.target.value = inputValue.replace(/[^A-Za-z0-9 ]/g, '');
      }
    });


  });
}

// Apply input restrictions to specific input fields by class name
restrictInputByClass('allow-number');
restrictInputByClass('allow-characters');
restrictInputByClass('allow-special-characters');

restrictInputByClass('allow-email');
restrictInputByClass('allow-letter');
restrictInputByClass('allow-phone');
restrictInputByClass('allow-name');

// Get all elements with the 'allow-email' class
var emailFields = document.querySelectorAll('.allow-email');

// Define a function to handle the blur event for email fields
function handleEmailBlur() {
    //var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
    var mailformat = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    var inputText = this.value;

    if(inputText.match(mailformat))
    {

    } else {
        this.value = '';
    }
}

//Verify CAC
function verifyCac() {
    var cacNumber = $.trim($('#company_cac_number').val());
    var token = $("input[name='_token']").val();

    if (!cacNumber) {
        Swal.fire({
            title: 'Missing Input',
            text: 'Please enter a CAC/RC Number first to verify.',
            icon: 'warning',
            confirmButtonColor: '#182c76'
        });
        return;
    }

    // Change button state to loading
    $('#verifyCacBtn').html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);
    $('#cac_feedback').html("...verifying").removeClass("text-danger text-success");

    $.ajax({
        type: "POST",
        url: "{{ route('verify_cac') }}",
        data: {
            cac_number: cacNumber,
            _token: token
        },
        success: function(response) {
            // Reset button
            $('#verifyCacBtn').html('Verify').prop('disabled', false);

            // Catch the local duplicate flag first
            if (response.is_duplicate) {
                // Clear any leftover data in auto-populated inputs
                $('#company_name').val('');
                $('#company_tax_number').val('');
                $('#company_email').val('');
                $('#company_tel').val('');
                
                $('#cac_feedback').html("Duplicate Registration Detected").addClass("text-danger");
                
                Swal.fire({
                    title: 'Duplicate Registration',
                    text: response.message,
                    icon: 'warning',
                    confirmButtonColor: '#182c76'
                });
                return; // Stop execution
            }

            // Proceed with external API data parsing if not a duplicate
            if (response.success && response.tinRecord && response.tinRecord.name) {
                // Populate the fields
                $('#company_name').val(response.tinRecord.name).css('border', '1px solid #ccc').removeClass('red-border');
                $('#company_tax_number').val(response.tinRecord.tin).css('border', '1px solid #ccc').removeClass('red-border');
                $('#company_email').val(response.tinRecord.email).css('border', '1px solid #ccc').removeClass('red-border');
                $('#company_tel').val(response.tinRecord.phone).css('border', '1px solid #ccc').removeClass('red-border');
                
                $('#cac_feedback').html("Verification successful <i class='fa fa-check'></i>").addClass("text-success");
            } else {
                // Clear fields if validation data failed
                $('#company_name').val('');
                $('#company_tax_number').val('');
                $('#company_email').val('');
                $('#company_tel').val('');
                
                $('#cac_feedback').html("Verification failed. Please check the number.").addClass("text-danger");
                
                Swal.fire({
                    title: 'Verification Failed',
                    text: response.message || 'The verification service returned an empty record. Please try again later.',
                    icon: 'error',
                    confirmButtonColor: '#182c76'
                });
            }
        },
    });
}

// Attach blur event listener to each 'allow-email' field
emailFields.forEach(function (field) {
  field.addEventListener('blur', handleEmailBlur);
});




var timeout;

$('form').on('input', 'input#b_owner_email', function (e) {
    var val = $.trim($(this).val());
    var toks = $("input[name='_token']").val();

    clearTimeout(timeout);

    timeout = setTimeout(function () {
        // If email is a valid email, allow the AJAX call
        if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,})+$/.test(val)) {
            $.ajax({
                type: "POST",
                data: {
                    email: val,
                    _token: toks
                },
                url: "{{ route('username_check') }}",
                beforeSend: function () {
                    $('span.user_feedback').html("...checking <img src='{{ asset('assets/img/loading.gif') }}'/> ");
                }
            }).done(function (r) {
                if (r == "exists") {
                    email_avail = false;
                    $('span.user_feedback').removeClass("text-success").addClass("text-danger").html("Email is already taken <i style='color:white' class='fa fa-times-circle'></i>");
                } else if (r == "available") {
                    email_avail = true;
                    $('span.user_feedback').removeClass("text-danger").addClass("text-success").html("Email is Available <i style='color:white' class='fa fa-check'></i>");
                }
            }).fail(function () {
                // Handle AJAX failure, e.g., show an error message
                console.error("AJAX request failed.");
            });
        } else {
            email_avail = false;
            //$('input#auth_rep_email').css('border', '1px solid #ccc');
            $('span.user_feedback').removeClass("text-success").removeClass("text-danger").html("");
        }
    }, 500); // Debounce time in milliseconds
});


/*
// Get a reference to the form element
const form = document.getElementById('msform'); // Replace 'your-form-id' with the actual form ID
// Add an event listener for the form submit event
form.addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default form submission behavior


    else {
        // Both reCAPTCHA and email availability checks passed; submit the form
        form.submit();
    }
});*/


document.getElementById('regSubmitBtn').addEventListener('click', function (e) {

    const requiredFileInputs = document.querySelectorAll('.file-input[required]');
    let hasMissingFiles = false;

    requiredFileInputs.forEach(function (fileInput) {
        if (fileInput.files.length === 0) {
            // No file selected for this input
            hasMissingFiles = true;
        }
    });


    // Check if the reCAPTCHA response is empty
    //const recaptchaResponse = grecaptcha.getResponse();

    var term_of_use = document.getElementById("term_of_use");



    if (email_avail == false) {
        // Email availability check failed; display an error message
        Swal.fire({
            title: 'Error',
            text: 'The email address you provided for the authorized representative is already registered in our system',
            icon: 'error',
            confirmButtonColor: '#182c76', // Change the button color
            confirmButtonText: 'OK', // Change the button text
        });


    }else if (hasMissingFiles) {
        // At least one required file input is not attached, show a SweetAlert error message

        Swal.fire({
                title: 'Error',
                text: 'Please select a PDF file for all required documents, Every document name labeled with an asterisk (*) is mandatory',
                icon: 'error',
                confirmButtonColor: '#182c76', // Change the button color
                confirmButtonText: 'OK', // Change the button text
            });

    }/*else if (recaptchaResponse === '') {
        // reCAPTCHA challenge not completed; display an error message
        Swal.fire({
            title: 'Error',
            text: 'Please complete the reCAPTCHA challenge before submitting the form',
            icon: 'error',
            confirmButtonColor: '#182c76', // Change the button color
            confirmButtonText: 'OK', // Change the button text
        });

    }*/
    else if (!term_of_use.checked) {
        Swal.fire({
            title: 'Error',
            text: 'You have yet to accept our terms of use',
            icon: 'error',
            confirmButtonColor: '#182c76', // Change the button color
            confirmButtonText: 'OK', // Change the button text
        });
    }
    else {

        var prevBtn =  document.getElementById("prevBtn");
        var regSubmitBtn = document.getElementById("regSubmitBtn");
        var spinner = document.getElementById("spinner");

        // Disable the button
        regSubmitBtn.disabled = true;
        prevBtn.disabled = true;
        $("#prevBtn").prop('disabled',true);

        $(".regSubmitBtnText").hide();

        // Show the spinner
        spinner.style.display = "inline-block";

        const myForm = document.getElementById('msform');
        // Trigger form submission
        myForm.submit();
    }

});




</script>


@endsection


@endsection
