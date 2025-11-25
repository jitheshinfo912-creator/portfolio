
@extends('layout')

@section('content')
<h2 class="text-2xl font-semibold mb-4">Projects</h2>

<div class="grid md:grid-cols-2 gap-6">

    <div class="bg-white p-6 shadow rounded">
        <h3 class="text-xl font-semibold">Project One</h3>
        <p class="text-gray-600">Short description about the project.</p>
        <a href="#" class="text-blue-600">View on GitHub</a>
    </div>

    <div class="bg-white p-6 shadow rounded">
        <h3 class="text-xl font-semibold">Project Two</h3>
        <p class="text-gray-600">Short description about the project.</p>
        <a href="#" class="text-blue-600">View on GitHub</a>
    </div>

</div>
@endsection
