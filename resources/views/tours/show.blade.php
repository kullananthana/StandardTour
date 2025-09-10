@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="bg-white rounded-lg shadow p-4 mb-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold text-brandGray">
            รายละเอียดแพ็คเกจทัวร์
        </h1>

        <div class="text-sm text-gray-500 font-semibold">
            <a href="{{ route('tours.index') }}" class="hover:text-brandPurple">หน้าหลัก</a> /
            <a href="{{ route('tours.index', ['continent' => $tour->country->continent ?? 'asia']) }}" 
            class="hover:text-brandPurple">
            {{ $tour->country->continent_name ?? 'ทัวร์เอเชีย' }}
            </a> /
            <span class="text-brandPurple">รายละเอียดแพ็คเกจทัวร์</span>
        </div>
    </div>


    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <img src="{{ asset($tour->cover_image) }}" 
                    alt="{{ $tour->title }}" 
                    class="w-full rounded-lg shadow">
            </div>

            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $tour->title }}</h1>

                <div class="flex items-center gap-3 mb-3">
                    <img src="{{ asset($tour->airline_logo) }}" alt="{{ $tour->airline }}" class="h-6">
                </div>

                <div class="flex items-center justify-between border-t pb-2 mb-4">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-brandPurple"></i>
                        <span class="font-semibold text-gray-700">จุดหมายปลายทาง</span>

                        @if(!empty($tour->destinations))
                            <div class="flex flex-wrap gap-2 ml-2">
                                @foreach($tour->destinations as $destination)
                                    <span class="px-2 py-1 bg-brandPurple text-white rounded text-xs">
                                        {{ $destination->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <span>แชร์</span>
                        <button type="button" class="text-gray-600 hover:text-pink-600">
                            <i class="bi bi-share-fill text-lg"></i>
                        </button>

                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                        target="_blank" class="text-blue-600 hover:text-blue-800">
                            <i class="fab fa-facebook fa-lg"></i>
                        </a>

                        <a href="https://line.me/R/msg/text/?{{ urlencode($tour->title . ' ' . request()->fullUrl()) }}" 
                        target="_blank" class="text-green-500 hover:text-green-700">
                            <i class="fab fa-line fa-lg"></i>
                        </a>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 font-medium">ราคาเริ่มต้น</span>
                        <p class="text-pink-600 font-bold text-2xl">
                            ฿{{ number_format($tour->price, 0) }}
                        </p>
                    </div>

                    <a href="#" class="px-5 py-2 bg-red-500 text-white font-semibold rounded-full shadow hover:bg-red-600 transition">
                        จองเลย
                    </a>

                    <a href="https://line.me/R/ti/p/@yourlineid" target="_blank"
                    class="px-5 py-2 bg-green-500 text-white font-semibold rounded-full shadow hover:bg-green-600 transition flex items-center gap-2">
                        <i class="bi bi-line"></i> ติดต่อเรา
                    </a>

                    <a href="{{ asset('storage/' . $tour->program_pdf) }}" target="_blank"
                    class="px-5 py-2 border-2 border-brandPurple text-brandPurple font-semibold rounded-full shadow hover:bg-purple-50 transition flex items-center gap-2">
                        <i class="bi bi-download"></i> ดาวน์โหลดโปรแกรมทัวร์
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 text-sm text-gray-700">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-ticket-perforated text-brandPurple"></i>
                            <strong>รหัสทัวร์:</strong> {{ $tour->code }}
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-airplane text-brandPurple"></i>
                            <strong>สายการบิน:</strong> {{ $tour->airline }}
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-geo-alt text-brandPurple"></i>
                            <strong>เส้นทาง:</strong> {{ $tour->route }}
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-egg-fried text-brandPurple"></i>
                            <strong>มื้ออาหาร:</strong> {{ $tour->meals }} มื้อ
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-calendar-week text-brandPurple"></i>
                            <strong>ระยะเวลาเดินทาง:</strong> {{ $tour->days }} วัน {{ $tour->nights }} คืน
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-building text-brandPurple"></i>
                            <strong>ระดับโรงแรม:</strong>
                            <span class="flex text-yellow-400">
                                @for($i = 0; $i < $tour->stars; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-pink-50 border border-pink-200 rounded-lg shadow p-4 mt-6">
                    <h3 class="font-semibold text-brandPurple mb-2">
                        Highlight! ไฮไลท์ทัวร์
                    </h3>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $tour->highlight ?? 'ยังไม่มีข้อมูลไฮไลท์ทัวร์' }}
                    </p>
                </div>

                <hr class="my-6 border-t border-gray-300">

                <div>
                    <h3 class="font-semibold text-brandPurple mb-4">ข้อมูลสายการบิน</h3>

                   @if(!empty($tour->flights) && count($tour->flights) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($tour->flights as $flight)
                            <div class="border border-purple-400 rounded-lg shadow overflow-hidden">
                                <!-- หัวกล่อง -->
                                <div class="flex justify-between items-center bg-white text-center font-semibold text-gray-800 px-6 py-3">
                                    <span class="text-lg font-bold">{{ $flight->depart_from }}</span>
                                    <span class="flex items-center text-brandPurple text-lg">
                                        <i class="bi bi-airplane"></i>
                                    </span>
                                    <span class="text-lg font-bold">{{ $flight->arrive_to }}</span>
                                </div>

                                <!-- เส้นคั่นสีม่วง -->
                                <div class="flex justify-between items-center bg-brandPurple text-white text-sm font-semibold px-4 py-2">
                                    <span>{{ $loop->first ? 'ไฟลท์ขาไป' : 'ไฟลท์ขากลับ' }}</span>
                                    <div class="flex gap-8">
                                        <span>เวลาออก</span>
                                        <span>เวลาถึง</span>
                                    </div>
                                </div>

                                <!-- ข้อมูลไฟลท์ -->
                                <div class="grid grid-cols-3 text-center text-sm py-4">
                                    <div>
                                        <div class="font-bold text-gray-800">{{ $flight->flight_code }}</div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800">
                                            {{ \Carbon\Carbon::parse($flight->depart_time)->format('H:i') }} น.
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800">
                                            {{ \Carbon\Carbon::parse($flight->arrive_time)->format('H:i') }} น.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">ยังไม่มีข้อมูลสายการบิน</p>
                @endif

                </div>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="font-semibold text-brandPurple mb-4">
                แกลลอรี่รูปภาพโปรแกรมทัวร์
            </h3>

            @if(!empty($tour->images) && count($tour->images) > 0)
                <div class="relative">
                    <button id="gallery-prev" 
                        class="absolute left-0 top-1/2 transform -translate-y-1/2 text-brandPurple z-10">
                        <i class="bi bi-arrow-left-circle text-2xl"></i>
                    </button>

                    <div id="gallery-wrapper" class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory px-10">
                        @foreach($tour->images as $image)
                            <div class="snap-center flex-shrink-0 w-80 h-52 rounded-xl overflow-hidden shadow">
                                <img src="{{ asset($image->image_path) }}" 
                                    alt="Gallery Image"
                                    class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>

                    <button id="gallery-next" 
                        class="absolute right-0 top-1/2 transform -translate-y-1/2 text-brandPurple z-10">
                        <i class="bi bi-arrow-right-circle text-2xl"></i>
                    </button>
                </div>
            @else
                <p class="text-gray-500 text-sm">ยังไม่มีแกลลอรี่รูปภาพ</p>
            @endif
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const wrapper = document.getElementById("gallery-wrapper");
                document.getElementById("gallery-prev").addEventListener("click", () => {
                    wrapper.scrollBy({ left: -300, behavior: "smooth" });
                });
                document.getElementById("gallery-next").addEventListener("click", () => {
                    wrapper.scrollBy({ left: 300, behavior: "smooth" });
                });
            });
        </script>
    </div>


    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h2 class="text-xl font-semibold text-brandPurple mb-4 flex items-center gap-2">
            รายละเอียด ข้อมูลการเดินทาง
        </h2>

        <div class="flex items-center gap-2 mb-4 text-gray-700 font-medium">
            <i class="bi bi-calendar-date text-brandPurple"></i>
            <span>วันเดินทางและค่าใช้จ่าย</span>
        </div>

        @if(!empty($tour->schedules) && count($tour->schedules) > 0)
            <table class="w-full text-sm rounded-lg overflow-hidden">
                <thead>
                    <tr class="text-center text-gray-700 border-t border-b border-gray-200">
                        <th class="p-3">กำหนดการเดินทาง</th>
                        <th class="p-3">ราคาผู้ใหญ่ / ท่าน</th>
                        <th class="p-3">ราคาเด็ก 2–10 ปี / ท่าน</th>
                        <th class="p-3">พักเดี่ยวเพิ่ม / ท่าน</th>
                        <th class="p-3">จำนวนที่นั่ง</th>
                        <th class="p-3">ที่นั่งคงเหลือ</th>
                        <th class="p-3">การจอง</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tour->schedules as $schedule)
                        <tr class="text-center">
                            <td class="p-3 text-left">
                                @if($schedule->status === 'เต็ม')
                                    <span class="px-2 py-1 bg-gray-800 text-white text-xs rounded">เต็ม</span>
                                @elseif($schedule->status === 'flash')
                                    <span class="px-2 py-1 bg-pink-600 text-white text-xs rounded">FLASH SALE</span>
                                @else
                                    <span class="px-2 py-1 bg-green-500 text-white text-xs rounded">ว่าง</span>
                                @endif
                                <span class="ml-2">{{ $schedule->date_range }}</span>
                            </td>
                            <td class="p-3 font-bold 
                                    {{ $schedule->status === 'flash' ? 'text-red-500' : 'text-gray-800' }}">
                                {{ number_format($schedule->price_adult, 2) }}
                            </td>
                            <td class="p-3 text-gray-600">
                                {{ $schedule->price_child > 0 ? number_format($schedule->price_child, 2) : '-' }}
                            </td>
                            <td class="p-3 text-gray-600">
                                {{ number_format($schedule->single_room, 2) }}
                            </td>
                            <td class="p-3">{{ $schedule->total_seats }}</td>
                            <td class="p-3 
                                    {{ $schedule->remaining_seats == 0 ? 'text-red-500 font-bold' : 'text-gray-800' }}">
                                {{ $schedule->remaining_seats }}
                            </td>
                            <td class="p-3 flex justify-center gap-2">
                                @if($schedule->remaining_seats > 0)
                                    <a href="#"
                                    class="px-3 py-1 bg-red-500 shadow text-white rounded-full hover:bg-red-600 transition text-xs">
                                        จองเลย
                                    </a>
                                @endif
                                <a href="https://line.me/R/ti/p/@yourlineid" target="_blank"
                                class="px-3 py-1 bg-green-500 shadow text-white rounded-full hover:bg-green-600 transition text-xs flex items-end gap-1">
                                    <i class="bi bi-line"></i> ติดต่อเรา
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 text-sm">ยังไม่มีข้อมูลตารางการเดินทาง</p>
        @endif
    </div>



    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h2 class="text-lg font-semibold text-brandPurple mb-4 flex items-center gap-2">
            <div class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-current text-brandPurple border-brandPurple">
                <i class="bi bi-currency-bitcoin"></i>
            </div>
            อัตราค่าบริการรวม
        </h2>
        <ul class="space-y-2 text-gray-700 text-sm">
            @foreach($tour->includeServices as $service)
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-green-500 mt-1"></i>
                    <span>{{ $service->service }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h2 class="text-lg font-semibold text-brandPurple mb-4 flex items-center gap-2">
            <span class="flex items-center justify-center w-10 h-10 rounded-full border-2 border-current text-brandPurple border-brandPurple">
                <i class="bi bi-x-lg"></i>
            </span>
            อัตราค่าบริการไม่รวม
        </h2>

        <ul class="space-y-2 text-gray-700 text-sm">
            @foreach($tour->excludeServices as $service)
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-xmark text-red-500 mt-1"></i>
                    <span>{{ $service->service }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h2 class="text-lg font-semibold text-brandPurple mb-4">
            รายละเอียดโปรแกรมทัวร์
        </h2>

        <div id="flipbook" 
            class="shadow-lg border rounded-lg overflow-hidden"
            style="width:900px; height:600px; margin:auto;">
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/turn.js/4/turn.min.js"></script>

        <script>
        document.addEventListener("DOMContentLoaded", function() {
            const pdfUrl = "{{ asset('storage/' . $tour->program_pdf) }}";

            pdfjsLib.GlobalWorkerOptions.workerSrc =
                "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js";

            pdfjsLib.getDocument(pdfUrl).promise.then(function(pdf) {
                let renderTasks = [];

                function renderPage(num) {
                    return pdf.getPage(num).then(function(page) {
                        let viewport = page.getViewport({ scale: 1.2 });
                        let canvas = document.createElement("canvas");
                        let context = canvas.getContext("2d");
                        canvas.width = viewport.width;
                        canvas.height = viewport.height;

                        let renderContext = { canvasContext: context, viewport: viewport };

                        return page.render(renderContext).promise.then(function() {
                            let pageDiv = document.createElement("div");
                            pageDiv.classList.add("page");
                            pageDiv.appendChild(canvas);
                            return pageDiv;
                        });
                    });
                }

                for (let i = 1; i <= pdf.numPages; i++) {
                    renderTasks.push(renderPage(i));
                }

                Promise.all(renderTasks).then(function(pages) {
                    const flipbook = $("#flipbook");
                    pages.forEach(p => flipbook.append(p));

                    flipbook.turn({
                        width: 900,
                        height: 600,
                        autoCenter: true,
                        display: "double"
                    });
                });
            });
        });
        </script>
    </div>

    <div class="mt-12">
        <h4 class="text-xl font-semibold text-gray-800 mb-6 text-center">
            แนะนำ
        </h4>
        <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">
            โปรแกรมทัวร์ที่น่าสนใจ
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedTours as $related)
                @include('components.tour-card', ['tour' => $related])
            @endforeach
        </div>
    </div>

    <style>
    #flipbook {
        margin: auto;
    }
    #flipbook .page {
        background: white;
        box-shadow: 0 0 10px #ccc;
    }
    </style>
</div>
@endsection
