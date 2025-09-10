@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-brandPurple">
        แพ็คเกจทัวร์ต่างประเทศ: ทวีปเอเชีย
    </h2>

    <select onchange="window.location.href=this.value"
            class="border rounded p-2">
        <option value="{{ route('tours.index', array_merge(request()->except('sort'), ['sort' => 'hot'])) }}">Hot</option>
        <option value="{{ route('tours.index', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}">฿ ราคา ↑</option>
        <option value="{{ route('tours.index', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}">฿ ราคา ↓</option>
        <option value="{{ route('tours.index', array_merge(request()->except('sort'), ['sort' => 'date'])) }}">วันเดินทาง</option>
        <option value="{{ route('tours.index', array_merge(request()->except('sort'), ['sort' => 'popular'])) }}">ความนิยม</option>
    </select>
</div>

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 md:col-span-3">
        @include('components.sidebar')
    </div>
    <div class="col-span-12 md:col-span-9">
        @livewire('tour-list')
    </div>
</div>
@endsection
