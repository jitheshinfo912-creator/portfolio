
@extends('layout')

@section('content')
<h2 class="text-2xl font-semibold mb-4">Projects</h2>

<div class="grid md:grid-cols-2 gap-6">

    <div class="bg-white p-6 shadow rounded">
        <h3 class="text-xl font-semibold">Starcool Call Center</h3>
        <p class="text-gray-600">Complaint logging and technician assignment system for managing electrical
 service requests.</p>
        {{-- <a href="#" class="text-blue-600">View on GitHub</a> --}}
    </div>

    <div class="bg-white p-6 shadow rounded">
        <h3 class="text-xl font-semibold">Sand Pos</h3>
        <p class="text-gray-600">Online sand booking system where customers generate a token and collect sand onsite.    .</p>
        {{-- <a href="#" class="text-blue-600">View on GitHub</a> --}}
    </div>

     <div class="bg-white p-6 shadow rounded">
        <h3 class="text-xl font-semibold">Resturant KOT</h3>
        <p class="text-gray-600">Kitchen Order Tracking System.</p>
        {{-- <a href="#" class="text-blue-600">View on GitHub</a> --}}
    </div>
<div class="bg-white p-6 shadow rounded">
        <h3 class="text-xl font-semibold">Eazy Gym</h3>
        <p class="text-gray-600">Gym membership management system.</p>
        {{-- <a href="#" class="text-blue-600">View on GitHub</a> --}}
    </div>
</div>
@endsection
