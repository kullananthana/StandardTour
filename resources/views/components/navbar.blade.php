<header class="relative bg-white shadow text-xs">
    <div class="bg-brandLightPink text-white px-6 py-2 flex justify-between items-center rounded-br-2xl relative z-20"
         style="width: calc(100% - 150px);">
         <div class="space-x-6">
            <span class="">
                <i class="bi bi-buildings-fill"></i>
                บริษัทสแตนดาร์ดทัวร์ จำกัด บริการด้วยจิต ดูแลด้วยใจ 34 ปี ใบอณุญาตเลขที่ 21/00296
            </span>
            <span class="">
                <i class="bi bi-geo-alt-fill"></i>
                172/8 ถนนช้างคลาน เทศบาลนครเชียงใหม่ จังหวัดเชียงใหม่ 50100
            </span>
            <span class="">
                <i class="bi bi-clock-fill"></i>
                จันทร์ ถึง ศุกร์ : 8.30 น. - 5.30 น.
            </span>
        </div>
        
        <div x-data="{ open: false }" class="relative inline-block text-left">
            <button @click="open = !open"
                class="flex items-center space-x-2 cursor-pointer focus:outline-none">
                <span class="text-white font-bold text-lg">Aa</span>
                <img src="https://flagcdn.com/w20/th.png" alt="TH" class="w-5 h-4 rounded-sm">
                <span class="text-white">ภาษาไทย</span>
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 text-white transform transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-cloak
                x-show="open"
                @click.away="open = false"
                x-transition
                class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                <div class="py-1">
                    <a href="{{ route('set.language', 'th') }}"
                    class="flex items-center space-x-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <img src="https://flagcdn.com/w20/th.png" alt="TH" class="w-5 h-4 rounded-sm">
                        <span>ภาษาไทย</span>
                    </a>
                    <a href="{{ route('set.language', 'en') }}"
                    class="flex items-center space-x-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-5 h-4 rounded-sm">
                        <span>English</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute top-0 right-0 h-full flex flex-col justify-center bg-brandPurple text-white px-4 py-2 space-y-3 z-10 w-64">
        <div class="flex space-x-3 justify-center items-center ml-[100px]">
            <a href="#"><i class="fab fa-facebook-f text-lg"></i></a>
            <a href="#"><i class="bi bi-line text-lg"></i></a>
            <a href="#"><i class="bi bi-wechat text-lg"></i></a>
            <a href="#"><i class="bi bi-whatsapp text-lg"></i></a>
        </div>
        <div class="flex items-center space-x-3">
            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-white">
                <i class="fa-solid fa-phone-volume text-[#9c3389] text-lg"></i>
            </div>
            <div class="text-left">
                <p class="font-semibold">สอบถามเพิ่มเติม/จองทริป</p>
                <p class="font-bold text-lg">081-681-5588</p>
            </div>
        </div>
    </div>

    <nav class="bg-white shadow px-6 py-2 flex justify-start items-center mt-2">
        <img src="{{ asset('images/logo.jpg') }}" alt="Standard Tour Logo" class="h-10 w-10">
        <ul class="flex space-x-6 ml-6 text-sm font-semibold">
            <li><a href="/" class="hover:text-brandPurple text-brandGray">หน้าแรก</a></li>
            <li><a href="#" class="hover:text-brandPurple text-brandGray">ท่องเที่ยวต่างประเทศ</a></li>
            <li><a href="#" class="hover:text-brandPurple text-brandGray">ท่องเที่ยวในประเทศ</a></li>
            <li><a href="#" class="hover:text-brandPurple text-brandGray">แพ็กเกจทัวร์</a></li>
            <li><a href="#" class="hover:text-brandPurple text-brandGray">จัดกรุ๊ปทัวร์ส่วนตัว</a></li>
            <li><a href="#" class="hover:text-brandPurple text-brandGray">โปรโมชั่น🔥</a></li>
            <li><a href="#" class="hover:text-brandPurple text-brandGray">รีวิว</a></li>
            <li><a href="#" class="hover:text-brandPurple text-brandGray">แกลลอรี่</a></li>
        </ul>
    </nav>
</header>
