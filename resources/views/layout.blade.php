<!DOCTYPE html>
<html>
<head>
    <title>Jithesh Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <nav class="bg-white shadow p-4 flex justify-between">
        <h1 class="text-xl font-bold">My Portfolio</h1>
        <div class="space-x-6">
            <a href="/" class="hover:text-blue-500">Home</a>
            <a href="/about" class="hover:text-blue-500">About</a>
            <a href="/skills" class="hover:text-blue-500">Skills</a>
            <a href="/projects" class="hover:text-blue-500">Projects</a>
            <a href="/contact" class="hover:text-blue-500">Contact</a>
        </div>
    </nav>

    <div class="p-8">
        @yield('content')
    </div>
</body>
</html>
