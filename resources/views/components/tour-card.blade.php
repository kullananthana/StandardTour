<div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition">
    <div class="relative rounded-lg overflow-hidden">
        <img src="{{ asset($tour->cover_image) }}" 
            alt="{{ $tour->title }}" 
            class="w-full h-48 object-cover">
        @if($tour->is_recommended)
            <div class="absolute top-2 left-2 bg-red-500 text-white text-xs px-3 py-1 rounded-md">
                แนะนำ
            </div>
        @endif
        <div class="absolute top-2 right-2 flex rounded-md overflow-hidden text-xs font-semibold">
            <div class="flex items-center px-2 py-1 bg-white text-brandPurple">
                <span>{{ $tour->days }}</span>
                <i class="bi bi-brightness-high-fill ml-1 text-brandPurple"></i>
            </div>
            <div class="flex items-center px-2 py-1 bg-pink-500 text-white">
                <span>{{ $tour->nights }}</span>
                <i class="bi bi-moon-fill ml-1"></i>
            </div>
        </div>
        <div class="absolute bottom-2 left-2">
            <span class="inline-block bg-brandPurple text-white text-xs px-3 py-1 rounded-md">
                <i class="fa-solid fa-plane-departure"></i> {{ \Carbon\Carbon::parse($tour->start_date)->translatedFormat('d M Y') }}
                - {{ \Carbon\Carbon::parse($tour->end_date)->translatedFormat('d M Y') }}
            </span>
        </div>
    </div>

    <div class="p-4 relative">
        <h3 class="text-gray-800 font-semibold text-lg leading-snug mb-2">
            {{ $tour->title }}
        </h3>

        <div class="flex items-center text-gray-500 text-sm mb-2 space-x-4">
            <span><i class="bi bi-geo-alt-fill text-brandPurple"></i> {{ $tour->country->name }}</span>
            <span><i class="bi bi-calendar-week text-brandPurple"></i> 
                {{ \Carbon\Carbon::parse($tour->start_date)->translatedFormat('M Y') }}
            </span>
            <span><i class="bi bi-book-fill text-brandPurple"></i> อีบุ๊ค</span>
        </div>

        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $tour->description }}</p>

        <div class="flex items-center justify-between border-t pt-3">
            <div>
                <div class="text-xs text-gray-500">รหัสทัวร์: {{ $tour->code }}</div>
                <div class="flex text-yellow-400 mt-1">
                    @for($i = 0; $i < 5; $i++)
                        <i class="bi bi-star-fill"></i>
                    @endfor
                </div>
            </div>
            <div class="text-brandPurple font-bold text-xl">
                ฿{{ number_format($tour->price, 2) }}
            </div>
        </div>

        <div class="flex items-center justify-between mt-2">
            <div class="flex items-center space-x-2">
                <img src="{{ asset($tour->airline_logo) }}" 
                    alt="{{ $tour->airline }}" class="h-6">
            </div>

            <a href="{{ route('tours.show', $tour->id) }}" 
            class="border-2 border-brandPurple text-brandPurple hover:bg-brandPurple hover:text-white text-sm font-semibold px-4 py-1 rounded-md transition">
                ดูรายละเอียด
            </a>
        </div>
    </div>
</div>
