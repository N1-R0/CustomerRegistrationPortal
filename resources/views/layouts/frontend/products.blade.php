@extends('layouts.frontend')

@section('content')
<div class="relative bg-cover bg-center bg-no-repeat h-64 md:h-80 flex items-center justify-center text-center text-white" style="background-image: url('{{asset('frontend/assets/img/banner/products.jpg')}}');">
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>
    <div class="relative z-10 px-4">
        <h1 class="text-3xl md:text-5xl font-bold mb-4">Products</h1>
        <ul class="flex items-center justify-center space-x-2 text-sm font-semibold tracking-wide uppercase">
            <li><a href="{{url('/')}}" class="hover:text-gray-300 transition"><i class="fas fa-home mr-1"></i> Home</a></li>
            <li>/</li>
            <li class="text-[#e63946]">Products</li>
        </ul>
    </div>
</div>

<div class="py-16 md:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="md:w-5/12 h-full">
                <img src="{{asset('frontend/assets/img/banner/products_page.jpg')}}" alt="Dangote Cement Products" class="w-full h-full object-cover">
            </div>
            <div class="md:w-7/12 p-8 md:p-12">
                <h2 class="text-2xl md:text-4xl font-bold text-[#0f1f38] mb-6 leading-tight">Explore our products below to find the perfect building materials for your needs.</h2>
                <p class="text-gray-600 mb-6">At Dangote Cement, we are committed to producing cement of dependable quality. When you buy our product, you are buying a promise of strength.</p>
                
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-[#e63946] mt-1 mr-3 text-lg"></i>
                        <div>
                            <span class="font-bold text-gray-800">Dangote 3X 42.5R</span> - Premium cement ensuring high strength, fast setting, and maximum yield.
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-[#e63946] mt-1 mr-3 text-lg"></i>
                        <div>
                            <span class="font-bold text-gray-800">Dangote BlocMaster</span> - The cement of choice for block makers. Delivers up to 50MPa in compressive strength after 28 days.
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-[#e63946] mt-1 mr-3 text-lg"></i>
                        <div>
                            <span class="font-bold text-gray-800">Dangote 3X 42.5N</span> - Excellent for general-purpose construction and concreting.
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-[#e63946] mt-1 mr-3 text-lg"></i>
                        <div>
                            <span class="font-bold text-gray-800">Dangote Falcon</span> - High-quality multi-purpose cement suitable for a variety of domestic and commercial applications.
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection