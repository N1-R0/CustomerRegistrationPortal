@extends('layouts.frontend')

@section('content')
<div class="relative bg-cover bg-center bg-no-repeat h-64 md:h-80 flex items-center justify-center text-center text-white" style="background-image: url('{{asset('frontend/assets/img/banner/slide_6.jpg')}}');">
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>
    <div class="relative z-10 px-4">
        <h1 class="text-3xl md:text-5xl font-bold mb-4">Requirements</h1>
        <ul class="flex items-center justify-center space-x-2 text-sm font-semibold tracking-wide uppercase">
            <li><a href="{{url('/')}}" class="hover:text-gray-300 transition"><i class="fas fa-home mr-1"></i> Home</a></li>
            <li>/</li>
            <li class="text-[#e63946]">Requirements</li>
        </ul>
    </div>
</div>

<div class="py-16 md:py-24 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-lg rounded-xl p-8 md:p-12 border-t-4 border-[#0f1f38]">
            <h2 class="text-3xl font-bold text-[#0f1f38] mb-6">Distributor Registration Requirements</h2>
            <p class="text-gray-600 mb-8">To facilitate your registration process to become a credible Dangote Cement distributor, please ensure that you have the necessary documents ready. The following checklist will guide you through the required documentation:</p>

            <div class="overflow-x-auto mb-8 rounded-lg shadow-sm">
                <table class="w-full text-left border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100 text-[#0f1f38]">
                            <th class="border border-gray-200 px-4 py-3 text-center font-bold w-16">S/N</th>
                            <th class="border border-gray-200 px-4 py-3 font-bold">Document Name</th>
                            <th class="border border-gray-200 px-4 py-3 text-center font-bold w-24">Required</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 bg-white">
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-200 px-4 py-3 text-center">1</td>
                            <td class="border border-gray-200 px-4 py-3">Certificate of Company Registration from the Corporate Affairs Commission (CAC)</td>
                            <td class="border border-gray-200 px-4 py-3 text-center text-green-600"><i class="fa fa-check"></i></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-200 px-4 py-3 text-center">2</td>
                            <td class="border border-gray-200 px-4 py-3">Application letter requesting to become a distributor</td>
                            <td class="border border-gray-200 px-4 py-3 text-center text-green-600"><i class="fa fa-check"></i></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-200 px-4 py-3 text-center">3</td>
                            <td class="border border-gray-200 px-4 py-3">Scanned copy of the Bank reference letter</td>
                            <td class="border border-gray-200 px-4 py-3 text-center text-green-600"><i class="fa fa-check"></i></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-200 px-4 py-3 text-center">4</td>
                            <td class="border border-gray-200 px-4 py-3">Passport photograph of the company's proprietor/MD</td>
                            <td class="border border-gray-200 px-4 py-3 text-center text-green-600"><i class="fa fa-check"></i></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-200 px-4 py-3 text-center">5</td>
                            <td class="border border-gray-200 px-4 py-3">Passport photograph of the company's representative</td>
                            <td class="border border-gray-200 px-4 py-3 text-center text-green-600"><i class="fa fa-check"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h4 class="text-xl font-bold text-[#0f1f38] mb-4">Important Notes:</h4>
            <ul class="list-disc pl-5 text-gray-600 mb-8 space-y-2">
                <li>Ensure that all documents are clear, legible, and up-to-date.</li>
                <li>You will need proof of adequate storage capacity (dry warehouse) and the capability to handle distribution.</li>
                <li>Purchase is strictly on a cash and carry basis once approved.</li>
            </ul>

            <h4 class="text-xl font-bold text-[#0f1f38] mb-4">Get Started:</h4>
            <p class="text-gray-600 mb-6">When you have all the required documents ready, proceed to the <a href="{{url('/register')}}" class="text-[#e63946] font-bold hover:underline">Registration Portal</a> to begin your application.</p>
            
            <div class="bg-blue-50 border-l-4 border-[#0f1f38] p-4 text-sm text-gray-700 italic">
                Thank you for choosing Dangote Cement Plc! If you encounter any challenges or have questions, feel free to contact our Customer Care team.
            </div>
        </div>
    </div>
</div>
@endsection