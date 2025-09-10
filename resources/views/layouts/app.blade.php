<!DOCTYPE html>
<html lang="th">
<head>
    @livewireStyles
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Standard Tour</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anuphan:wght@300;400;500;600;700&display=swap">    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/turn.js/4/turn.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/turn.js/4.1.0/turn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <style>
        body {
            font-family: 'Anuphan', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    @include('components.navbar')
    <section class="relative w-full">
        <img src="{{ asset('images/banner.jpg') }}" 
             alt="Banner" 
             class="w-full h-[400px] object-cover">
             
    </section>
    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <section class="bg-[#fff3fa] text-white py-12">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-2xl font-bold">SUBSCRIBE</h2>
            <h2 class="text-2xl font-bold mb-4">TO OUR NEWSLETTER</h2>
            @if(session('success'))
                <div class="mb-4 text-green-200 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex w-full shadow-md rounded-50 overflow-hidden">
                <input 
                type="email" 
                placeholder="Your Email" 
                class="flex-1 px-4 py-3 text-gray-700 focus:outline-none rounded-l-xl"
                >
                <button class="bg-brandPurple text-white font-semibold px-6 py-3 rounded-r-xl hover:bg-[#892d70]">
                SUBSCRIBE
                </button>
            </div>
        </div>
    </section>
    <div class="">
        @include('components.footer')
    </div>
    @livewireScripts
</body>
</html>