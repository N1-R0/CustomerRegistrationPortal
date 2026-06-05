<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Dangote Cement PLC Customer Registration Portal"> <!--[cite: 2] -->

    <!-- ========== Page Title ========== -->
    <title>Dangote Cement PLC</title> <!--[cite: 2] -->

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="{{asset('assets/img/favicon.png')}}" type="image/png"> <!--[cite: 2] -->

    <!-- ========== Tailwind CSS (via Vite) ========== -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- ========== External Stylesheets ========== -->
    <link href="{{asset('frontend/assets/css/font-awesome.min.css')}}" rel="stylesheet" /> <!--[cite: 2] -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/vex-js/dist/css/vex.css" /> <!--[cite: 2] -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/vex-js/dist/css/vex-theme-top.css" /> <!--[cite: 2] -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" /> <!--[cite: 2] -->

    <!-- ========== Google Fonts ========== -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet"> <!--[cite: 2] -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800" rel="stylesheet"> <!--[cite: 2] -->

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .se-pre-con {
            position: fixed; left: 0px; top: 0px; width: 100%; height: 100%; z-index: 999999; text-align: center; background-color: #fff;
        } <!--[cite: 2] -->
        .otp-input::-webkit-inner-spin-button, 
        .otp-input::-webkit-outer-spin-button { 
            -webkit-appearance: none; margin: 0; 
        }
    </style>
</head>

@php
    $minutes = 1; // Replace this with the number of minutes you want to convert[cite: 2]
    $seconds = $minutes * 60;
@endphp

<body class="antialiased bg-gray-50 text-gray-800">
    <!-- Preloader Start -->
    <div class="se-pre-con hidden"></div> <!--[cite: 2] -->

    <!-- Header ============================================= -->
    <header id="home" class="absolute top-0 w-full z-50">
        <nav class="w-full px-6 py-4 lg:px-12 flex items-center justify-between bg-black/30 lg:bg-transparent">
            
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{url('/')}}"> <!--[cite: 2] -->
                    <img src="{{asset('frontend/assets/img/logo-light.png')}}" class="h-16 lg:h-20" alt="Logo"> <!--[cite: 2] -->
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="lg:hidden">
                <button type="button" class="text-white hover:text-gray-300 focus:outline-none" id="mobile-menu-btn">
                    <i class="fa fa-bars text-2xl"></i> <!--[cite: 2] -->
                </button>
            </div>

            <!-- Center Navigation Links -->
            <div class="hidden lg:flex flex-1 justify-center space-x-8">
                <a href="{{url('/')}}" class="text-white font-bold text-sm uppercase tracking-wide hover:text-gray-300 transition">Home</a> <!--[cite: 2] -->
                <a href="{{route('products')}}" class="text-white font-bold text-sm uppercase tracking-wide hover:text-gray-300 transition">Products</a> <!--[cite: 2] -->
                <a href="{{route('requirements')}}" class="text-white font-bold text-sm uppercase tracking-wide hover:text-gray-300 transition">Requirements</a> <!--[cite: 2] -->
                <a href="{{route('verify-certificate')}}" class="text-white font-bold text-sm uppercase tracking-wide hover:text-gray-300 transition">Certificate Verification</a> <!--[cite: 2] -->
                <a href="{{route('contact_us')}}" class="text-white font-bold text-sm uppercase tracking-wide hover:text-gray-300 transition">Contact</a> <!--[cite: 2] -->
            </div>

            <!-- Right Side Auth Buttons -->
            <div class="hidden lg:flex items-center space-x-4">
                @if(session('authenticated')) <!--[cite: 2] -->
                    <button onclick="window.location = '{{route('dashboard')}}'" class="bg-[#0f1f38] hover:bg-[#1a365d] text-white text-sm font-bold uppercase tracking-wide px-5 py-2.5 rounded shadow flex items-center transition"> <!--[cite: 2] -->
                        <i class="fa fa-desktop mr-2"></i> Dashboard <!--[cite: 2] -->
                    </button>
                    <button onclick="$('#logout-form').submit()" class="bg-[#e63946] hover:bg-[#c1121f] text-white text-sm font-bold uppercase tracking-wide px-5 py-2.5 rounded shadow flex items-center transition"> <!--[cite: 2] -->
                        <i class="fas fa-sign-out-alt mr-2"></i> Sign Out <!--[cite: 2] -->
                    </button>
                    <form id="logout-form" action="<?php echo route('saml_logout') ?>" method="POST" class="hidden"> <!--[cite: 2] -->
                        <input type="hidden" name="_token" value="<?php echo csrf_token() ?>" /> <!--[cite: 2] -->
                    </form>
                @else
                    <button class="bg-[#0f1f38] hover:bg-[#1a365d] text-white text-sm font-bold uppercase tracking-wide px-5 py-2.5 rounded shadow flex items-center transition" data-modal-target="#basicModal">
                        <i class="fa fa-lock mr-2"></i> Login <!--[cite: 2] -->
                    </button>
                    <button onclick="window.location = '{{url('/register')}}'" class="bg-[#e63946] hover:bg-[#c1121f] text-white text-sm font-bold uppercase tracking-wide px-5 py-2.5 rounded shadow flex items-center transition"> <!--[cite: 2] -->
                        <i class="fa fa-user mr-2"></i> Register <!--[cite: 2] -->
                    </button>
                @endif
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="relative w-full min-h-screen">
        @yield('content') <!--[cite: 2] -->
    </main>

    <!-- Login/OTP/Forgot Password Modal -->
    <div id="basicModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md relative mx-4">
            <button type="button" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl modal-close" aria-label="Close">&times;</button>
            
            <div id="login-modal-body" class="p-8">
                <div class="text-center mb-6">
                    <img class="h-12 mx-auto mb-2" src="{{asset('frontend/assets/img/Dangote_Group_Logo.svg.png')}}" alt="Dangote Logo"> <!--[cite: 2] -->
                    <p class="font-bold text-[#171a4a]">Cement</p> <!--[cite: 2] -->
                </div>

                <!-- Login Form -->
                <form id="login-form"> <!--[cite: 2] -->
                    @csrf <!--[cite: 2] -->
                    <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-lock mr-2"></i> Login</h4> <!--[cite: 2] -->
                    
                    <div class="mb-4">
                        <input autocomplete="off" value="{{ session('login_error') }}" name="email" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Email*" type="email"> <!--[cite: 2] -->
                    </div>
                    <div class="mb-1 relative">
                        <input autocomplete="off" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-900 focus:outline-none" name="password" placeholder="Password*" type="password"> <!--[cite: 2] -->
                    </div>
                    <div class="text-red-500 text-xs login-error-message hidden min-h-[16px]"></div> <!--[cite: 2] -->

                    <div class="flex justify-between items-center my-4 text-sm">
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" id="login-remember" class="mr-2 rounded border-gray-300"> Remember Me <!--[cite: 2] -->
                        </label>
                        <a href="javascript:showforgotpassword()" class="text-blue-600 hover:underline">Lost your password?</a> <!--[cite: 2] -->
                    </div>

                    <button class="w-full bg-[#0f1f38] hover:bg-[#1a365d] text-white font-bold py-2.5 rounded transition flex justify-center items-center" type="button" id="login-button"> <!--[cite: 2] -->
                        <span class="btn-spinner hidden mr-2"><img height="16" src="{{ asset('assets/img/loading.gif') }}" alt="Loading..."></span> <!--[cite: 2] -->
                        <span class="btn-spinner-text">Login</span> <!--[cite: 2] -->
                    </button>

                    <div class="relative flex py-5 items-center">
                        <div class="flex-grow border-t border-gray-300"></div>
                        <span class="flex-shrink-0 mx-4 text-gray-400 text-sm">Or</span> <!--[cite: 2] -->
                        <div class="flex-grow border-t border-gray-300"></div>
                    </div>

                    <div class="text-center">
                        <a href="{{route('saml2_login','aad')}}" class="inline-flex items-center justify-center text-sm text-gray-700 hover:text-gray-900 font-medium"> <!--[cite: 2] -->
                            <img class="h-4 mr-2" src="{{asset('frontend/assets/img/microsoft_logo.png')}}" alt="Microsoft"> Sign in with Azure SSO <!--[cite: 2] -->
                        </a>
                    </div>
                </form>

                <!-- OTP Form -->
                <form id="otp-form" class="hidden"> <!--[cite: 2] -->
                    @csrf <!--[cite: 2] -->
                    <div class="text-center">
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-key mr-2"></i> Verify OTP</h4> <!--[cite: 2] -->
                        
                        <div class="flex justify-between gap-2 mb-4">
                            @for ($i = 1; $i <= 6; $i++) <!--[cite: 2] -->
                                <input inputmode="numeric" maxlength="1" class="otp-input w-12 h-12 text-center text-xl border border-gray-300 rounded focus:ring-2 focus:ring-blue-900 focus:outline-none" name="otp[]" id="otp-{{ $i }}" placeholder="*" type="text"> <!--[cite: 2] -->
                            @endfor
                        </div>
                        
                        <div class="text-red-500 text-xs login-error-message hidden mb-2"></div> <!--[cite: 2] -->

                        <button class="w-full bg-[#0f1f38] hover:bg-[#1a365d] text-white font-bold py-2.5 rounded transition flex justify-center items-center mb-4" type="button" id="otp-submit-button"> <!--[cite: 2] -->
                            <span class="btn-spinner hidden mr-2"><img height="16" src="{{ asset('assets/img/loading.gif') }}" alt="Loading..."></span> <!--[cite: 2] -->
                            <span class="btn-spinner-text">Submit OTP</span> <!--[cite: 2] -->
                        </button>

                        <p class="text-sm text-gray-600">Resend OTP in <span id="otp-timer" class="font-bold">{{$seconds}}</span> seconds |  <!--[cite: 2] -->
                            <img class="hidden inline h-3" id="otp_loading" src="{{ asset('assets/img/loading.gif') }}" alt="Loading..."> <!--[cite: 2] -->
                            <a href="#" id="resend-otp-link" class="text-blue-600 hover:underline disabled:text-gray-400">Resend OTP</a> <!--[cite: 2] -->
                        </p>
                    </div>
                </form>

                <!-- Forgot Password Form -->
                <form id="forgot-password-form" class="hidden"> <!--[cite: 2] -->
                    @csrf <!--[cite: 2] -->
                    <div class="text-center">
                        <h4 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-lock mr-2"></i> Forgot Password</h4> <!--[cite: 2] -->
                        
                        <div class="mb-4">
                            <input autocomplete="off" name="forgot_password_email" id="forgot_password_email" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Email*" type="email"> <!--[cite: 2] -->
                            <div class="text-red-500 text-xs recovery-error-message hidden mt-1"></div> <!--[cite: 2] -->
                        </div>

                        <button class="w-full bg-[#0f1f38] hover:bg-[#1a365d] text-white font-bold py-2.5 rounded transition flex justify-center items-center mb-4" type="button" id="recovery-submit-button"> <!--[cite: 2] -->
                            <span class="btn-spinner hidden mr-2"><img height="16" src="{{ asset('assets/img/loading.gif') }}" alt="Loading..."></span> <!--[cite: 2] -->
                            <span class="btn-spinner-text">Send Recovery Email</span> <!--[cite: 2] -->
                        </button>

                        <p class="text-sm"><a href="javascript:backToLogin()" class="text-blue-600 hover:underline">Back to Login</a></p> <!--[cite: 2] -->
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer ============================================= -->
    <footer class="bg-gray-900 text-gray-300 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm">
                <div class="mb-4 md:mb-0 text-center md:text-left">
                    <p>&copy; Copyright {{date('Y')}}. All Rights Reserved by Dangote Petroleum Refinery & Petrochemicals</p> <!--[cite: 2] -->
                </div>
                <div class="flex space-x-6">
                    <a href="{{route('terms_of_use')}}" class="hover:text-white transition">Terms of Use</a> <!--[cite: 2] -->
                    <a href="{{route('privacy')}}" class="hover:text-white transition">Privacy</a> <!--[cite: 2] -->
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery and Plugins -->
    <script src="{{asset('frontend/assets/js/jquery-1.12.4.min.js')}}"></script> <!--[cite: 2] -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!--[cite: 2] -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> <!--[cite: 2] -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/vex-js/dist/js/vex.combined.min.js"></script> <!--[cite: 2] -->

    <!-- Custom Logic -->
    <script>
        // Modal Trigger Logic
        $('[data-modal-target]').click(function() {
            $($(this).data('modal-target')).removeClass('hidden');
        });
        $('.modal-close').click(function() {
            $(this).closest('.fixed').addClass('hidden');
        });

        // View Toggles
        function showforgotpassword() {
           $("#forgot-password-form").removeClass('hidden');
           $("#login-form").addClass('hidden');
        }
        function backToLogin() {
           $("#forgot-password-form").addClass('hidden');
           $("#login-form").removeClass('hidden');
        }
        function showOtpForm() {
            document.getElementById('otp-form').classList.remove('hidden');
            startOtpTimer();
        }

        // Timer Logic
        let otpTimer;
        function startOtpTimer() {
            let timeLeft = {{$seconds}}; 
            otpTimer = setInterval(function () {
                document.getElementById('otp-timer').textContent = timeLeft;
                timeLeft--;
                if (timeLeft < 0) {
                    clearInterval(otpTimer);
                }
            }, 1000);
        }

        // OTP Input Focus Management
        $('.otp-input').on('input', function () {
            var sanitizedOtp = $(this).val().replace(/\D/g, '');
            if (sanitizedOtp.length > 0) {
                $(this).val(sanitizedOtp.charAt(0)); 
                $(this).next('.otp-input').focus(); 
            }
        });
        $('.otp-input').on('keydown', function (e) {
            if (e.which === 8 && $(this).val() === '') {
                $(this).prev('.otp-input').focus();
            }
        });

        // Auth Submission Logic
        $(document).ready(function() {
            $("#login-button").click(function() {
                var email = $("input[name='email']").val();
                var password = $("input[name='password']").val();

                if(email === '') {
                    $(".login-error-message").html("Email Field is required").removeClass('hidden');
                } else if (password === '') {
                    $(".login-error-message").html("Password Field is required").removeClass('hidden');
                } else {
                    $.ajax({
                        url: "{{ route('attempt_login') }}",
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}", email: email, password: password },
                        beforeSend() {
                            $("#login-button").prop('disabled', true);
                            $(".btn-spinner").removeClass('hidden');
                            $(".btn-spinner-text").addClass('hidden');
                        },
                        success: function(response) {
                            $("#login-button").prop('disabled', false);
                            $(".btn-spinner").addClass('hidden');
                            $(".btn-spinner-text").removeClass('hidden');

                            if (response.success) {
                                showOtpForm();
                                $("#login-form").addClass('hidden');
                                $(".login-error-message").addClass('hidden');
                                $('#otp-1').focus();
                            } else {
                                $(".login-error-message").html(response.message).removeClass('hidden');
                            }
                        },
                        error: function() {
                            $("#login-button").prop('disabled', false);
                            $(".btn-spinner").addClass('hidden');
                            $(".btn-spinner-text").removeClass('hidden');
                            $(".login-error-message").html("An error occurred during login.").removeClass('hidden');
                        }
                    });
                }
            });
            
            // OTP Submit
            $("#otp-submit-button").click(function() {
                var otp = $(".otp-input").map(function() { return $(this).val(); }).get().join('');
                if(otp === '') {
                    $(".login-error-message").html("OTP Field is required").removeClass('hidden');
                } else {
                    $.ajax({
                        url: "{{ route('verify_otp') }}",
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}", otp: otp },
                        beforeSend() {
                            $("#otp-submit-button").prop('disabled', true);
                            $(".btn-spinner").removeClass('hidden');
                            $(".btn-spinner-text").addClass('hidden');
                        },
                        success: function(response) {
                            if (response.success) {
                                window.location = '{{ route("dashboard") }}';
                            } else {
                                $("#otp-submit-button").prop('disabled', false);
                                $(".btn-spinner").addClass('hidden');
                                $(".btn-spinner-text").removeClass('hidden');
                                $(".login-error-message").html(response.message).removeClass('hidden');
                            }
                        }
                    });
                }
            });
        });

        // Initialize session error checks
        @if(Session::get('login_error'))
            setTimeout(function() { $("#basicModal").removeClass("hidden"); }, 100); 
        @endif
    </script>
    @yield('additional_js') <!--[cite: 2] -->
</body>
</html>