<div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($tours as $tour)
            <x-tour-card :tour="$tour" />
        @endforeach
    </div>

    @if($tours->hasMorePages())
        <div class="text-center mt-8">
            <button 
                wire:click="loadMore"
                class="px-6 py-3 rounded-xl bg-[#9c3389] text-white font-semibold shadow hover:opacity-90 transition">
                ดูทัวร์เพิ่มเติม
            </button>
        </div>
    @endif
</div>
