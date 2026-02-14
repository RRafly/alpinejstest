@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-sm" x-data>
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Dashboard Utama</h1>

    <div class="flex space-x-4 border-b border-gray-100 mb-4">
        <button @click="$store.tab.current = 'statistic'" 
                :class="$store.tab.current === 'statistic' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-gray-500'" 
                class="pb-2 px-1 font-medium transition cursor-pointer">
            Statistik
        </button>
        <button @click="$store.tab.current = 'activity'" 
                :class="$store.tab.current === 'activity' ? 'text-indigo-600 border-b-2 border-indigo-600' : 'text-gray-500'" 
                class="pb-2 px-1 font-medium transition cursor-pointer">
            Aktivitas Terbaru
        </button>
    </div>

    <div class="py-4">
        <div x-show="$store.tab.current === 'statistic'" x-cloak>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <p class="text-sm text-indigo-600">Total Pengunjung</p>
                    <p class="text-3xl font-bold">1.250</p>
                </div>
            </div>
        </div>

        <div x-show="$store.tab.current === 'activity'" x-cloak>
            <p class="text-gray-500 italic">Belum ada aktivitas terbaru...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/dashboard/index.js')
@endpush