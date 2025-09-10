<div class="space-y-6">
    <div class="bg-white shadow rounded-lg p-4 space-y-6 text-sm">
        <h5 class="font-bold text-lg text-brandGray">ค้นหาโปรแกรมทัวร์</h5>
        <div>
            <label class="block font-semibold mb-2">สถานที่</label>
            <input type="text" name="destination" value="{{ request('destination') }}"
                   class="w-full border rounded p-2" placeholder="ค้นหาจุดหมายปลายทาง">
        </div>

        <div>
            <label class="block font-semibold mb-2">ช่วงเวลาการเดินทาง</label>
            <div class="flex space-x-2">
                <input type="month" name="month" value="{{ request('month') }}" class="w-1/2 border rounded p-2">
                <input type="text" name="days" value="{{ request('days') }}" placeholder="20 - 25"
                       class="w-1/2 border rounded p-2">
            </div>
        </div>

        <div>
            <label class="block font-semibold mb-2">ความสนใจเกี่ยวกับการท่องเที่ยว</label>
            <input type="text" name="interest" value="{{ request('interest') }}"
                   class="w-full border rounded p-2" placeholder="ความสนใจเกี่ยวกับการท่องเที่ยว">
        </div>

        <h6 class="font-semibold">จุดหมายอื่น ๆ</h6>
        <div>
            <label class="block mb-1">ประเทศ</label>
            <select name="country" class="w-full border rounded p-2 auto-filter">
                <option value="">ค้นหาประเทศ</option>
                @foreach($countries ?? [] as $country)
                    <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>
                        {{ $country }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1">เมือง</label>
            <input type="text" name="city" value="{{ request('city') }}" class="w-full border rounded p-2 auto-filter" placeholder="ค้นหาเมือง">
        </div>

        <h6 class="font-semibold">สนามบิน</h6>
        <div>
            <label class="block mb-1">สนามบินต้นทาง</label>
            <input type="text" name="airport_from" value="{{ request('airport_from') }}"
                   class="w-full border rounded p-2 auto-filter" placeholder="สนามบินต้นทาง">
        </div>
        <div>
            <label class="block mb-1">สนามบินปลายทาง</label>
            <input type="text" name="airport_to" value="{{ request('airport_to') }}"
                   class="w-full border rounded p-2 auto-filter" placeholder="สนามบินปลายทาง">
        </div>

        <h6 class="font-semibold">ราคา</h6>
        <input type="range" min="2000" max="1000000" step="1000" value="{{ request('min_price', 2000) }}"
               class="w-full auto-filter" name="min_price">
        <p class="text-sm text-gray-500">
            {{ number_format(request('min_price', 2000)) }} – {{ number_format(request('max_price', 1000000)) }} บาท
        </p>

        <h6 class="font-semibold">ระดับโรงแรม</h6>
        <div class="flex space-x-1 text-yellow-500">
            @for ($i = 1; $i <= 5; $i++)
                <button type="button" data-value="{{ $i }}" class="star-filter">
                    ★
                </button>
            @endfor
        </div>

        <h6 class="font-semibold">มื้ออาหาร</h6>
        <div class="flex items-center space-x-3">
            <button type="button" class="decrease px-2 py-1 border rounded">-</button>
            <span id="mealCount">{{ request('meals', 2) }}</span>
            <button type="button" class="increase px-2 py-1 border rounded">+</button>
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
