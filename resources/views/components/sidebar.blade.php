<div class="space-y-6">
    <div class="bg-white shadow rounded-lg p-4 space-y-6 text-sm">
        <h5 class="font-bold text-lg text-brandGray">ค้นหาโปรแกรมทัวร์</h5>
        <div>
            <label class="block text-gray-500 text-xs mb-1">สถานที่</label>
            <div class="flex items-center border-b border-gray-300">
                <input type="text" name="destination" value="{{ request('destination') }}"
                       class="flex-1 font-semibold p-2 focus:outline-none"
                       placeholder="ค้นหาจุดหมายปลายทาง">
                <i class="bi bi-geo-alt-fill text-gray-500"></i>
            </div>
        </div>

        <div>
            <label class="block text-gray-500 text-xs mb-1">ช่วงเวลาการเดินทาง</label>
            <div class="flex gap-2">
                <div class="flex items-center flex-[0.6] border-b border-gray-300">
                    <input type="text" name="month" value="{{ request('month') }}"
                        placeholder="เดือน"
                        class="w-full font-semibold p-2 focus:outline-none">
                    <i class="bi bi-calendar text-gray-500"></i>
                </div>
                <div class="flex items-center flex-[0.4] border-b border-gray-300">
                    <input type="text" name="days" value="{{ request('days') }}" 
                        placeholder="วันที่"
                        class="w-full font-semibold p-2 focus:outline-none">
                    <i class="bi bi-calendar text-gray-500"></i>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-gray-500 text-xs mb-1">ความสนใจเกี่ยวกับการท่องเที่ยว</label>
            <div class="flex items-center border-b border-gray-300">
                <input type="text" name="interest" value="{{ request('interest') }}"
                       class="flex-1 font-semibold p-2 focus:outline-none"
                       placeholder="ความสนใจเกี่ยวกับการท่องเที่ยว">
                <i class="bi bi-geo-alt-fill text-gray-500"></i>
            </div>
        </div>

        <h5 class="font-bold text-lg text-brandGray">จุดหมายอื่น ๆ</h5>
        <div>
            <label class="block mb-1">ประเทศ</label>
            <div>
                <label class="block text-gray-500 text-xs mb-1">สถานที่</label>
                <div class="flex items-center border-b border-gray-300">
                    <input type="text" name="destination" value="{{ request('destination') }}"
                        class="flex-1 font-semibold p-2 focus:outline-none"
                        placeholder="ค้นหาประเทศ">
                    <i class="bi bi-geo-alt-fill text-gray-500"></i>
                </div>
            </div>
        </div>
        <div>
            <label class="block mb-1">เมือง</label>
            <div>
                <label class="block text-gray-500 text-xs mb-1">สถานที่</label>
                <div class="flex items-center border-b border-gray-300">
                    <input type="text" name="destination" value="{{ request('destination') }}"
                        class="flex-1 font-semibold p-2 focus:outline-none"
                        placeholder="ค้นหาเมือง">
                    <i class="bi bi-geo-alt-fill text-gray-500"></i>
                </div>
            </div>
        </div>

        <h5 class="font-bold text-lg text-brandGray">สนามบิน</h5>
        <div>
            <label class="block mb-1">สนามบินต้นทาง</label>
                <div class="flex items-center border-b border-gray-300">
                    <input type="text" name="destination" value="{{ request('destination') }}"
                        class="flex-1 font-semibold p-2 focus:outline-none"
                        placeholder="สนามบินต้นทาง">
                    <i class="fa-solid fa-plane-departure text-gray-500"></i>
                </div>
        </div>
        <div>
            <label class="block mb-1">สนามบินปลายทาง</label>
                <div class="flex items-center border-b border-gray-300">
                    <input type="text" name="destination" value="{{ request('destination') }}"
                        class="flex-1 font-semibold p-2 focus:outline-none"
                        placeholder="สนามบินปลายทาง">
                    <i class="fa-solid fa-plane-arrival text-gray-500"></i>
                </div>
        </div>

        <div x-data="{  
                min: {{ request('min_price', 2000) }},
                max: {{ request('max_price', 1000000) }},
                minValue: 2000,
                maxValue: 1000000,
                step: 1000
            }" class="space-y-3 w-full">

            <h5 class="font-bold text-lg text-brandGray">ราคา</h5>

            <div class="relative w-full h-6">
                <div class="absolute top-1/2 -translate-y-1/2 w-full h-[6px] bg-gray-200 rounded"></div>

                <div class="absolute top-1/2 -translate-y-1/2 h-[6px] bg-brandPurple rounded"
                    :style="`left:${(min - minValue) / (maxValue - minValue) * 100}%; 
                            width:${(max - min) / (maxValue - minValue) * 100}%;`">
                </div>

                <input type="range" x-model="min" :min="minValue" :max="maxValue" :step="step"
                    @input="if (parseInt(min) >= parseInt(max)) min = max - step"
                    class="absolute top-0 w-full"
                    name="min_price">

                <input type="range" x-model="max" :min="minValue" :max="maxValue" :step="step"
                    @input="if (parseInt(max) <= parseInt(min)) max = min + step"
                    class="absolute top-0 w-full"
                    name="max_price">
            </div>

            <div class="flex justify-between items-center text-sm text-gray-600">
                <span>
                    ฿<span x-text="Number(min).toLocaleString()"></span> – 
                    ฿<span x-text="Number(max).toLocaleString()"></span>
                </span>
                <button type="submit"
                    class="px-4 py-1 bg-brandPurple text-white rounded shadow hover:bg-purple-700 transition text-sm font-semibold">
                    ยืนยัน
                </button>
            </div>
        </div>

        <h5 class="font-bold text-lg text-brandGray">ระดับโรงแรม</h5>
        <div class="flex text-yellow-500 text-2xl">
            @for ($i = 1; $i <= 5; $i++)
                <button type="button" data-value="{{ $i }}" class="star-filter">
                    ★
                </button>
            @endfor
        </div>

        <h5 class="font-bold text-lg text-brandGray">มื้ออาหาร</h5>
        <div class="flex items-center space-x-3">
            <i class="decrease bi bi-dash-circle-fill text-brandPurple"></i>
            <span id="mealCount">{{ request('meals', 2) }}</span>
            <i class="increase bi bi-plus-circle-fill text-brandPurple"></i>
            <input type="hidden" name="meals" value="{{ request('meals', 2) }}" id="mealInput">
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-4">
        <h5 class="font-bold text-lg mb-2 text-brandGray">เลือกดูตามหมวดหมู่ประเทศ</h5>
        <ul class="space-y-1 text-sm">
            @foreach($countriesWithCount as $country => $count)
                <li>
                    <a href="{{ route('tours.index', ['country' => $country]) }}"
                       class="flex justify-between items-center hover:text-brandPurple">
                        <span>{{ $country }} ({{ $count }})</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const inputs = document.querySelectorAll(".auto-filter");
    inputs.forEach(input => {
        input.addEventListener("change", () => {
            document.querySelector("form").submit();
        });
    });

    const decrease = document.querySelector(".decrease");
    const increase = document.querySelector(".increase");
    const mealCount = document.querySelector("#mealCount");
    const mealInput = document.querySelector("#mealInput");

    decrease.addEventListener("click", () => {
        let val = parseInt(mealInput.value);
        if (val > 0) {
            val--;
            mealInput.value = val;
            mealCount.textContent = val;
            document.querySelector("form").submit();
        }
    });
    increase.addEventListener("click", () => {
        let val = parseInt(mealInput.value);
        val++;
        mealInput.value = val;
        mealCount.textContent = val;
        document.querySelector("form").submit();
    });
});
</script>
