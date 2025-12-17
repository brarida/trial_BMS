@extends('layout.master')

@section('content')
    
    {{-- MENGEMBALIKAN WRAPPER METRONIC YANG PALING STABIL --}}
    <div class="d-flex flex-column flex-root app-root" id="kt_content_container">
        
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page"> 
            
            {{-- HEADER: Dipertahankan di sini --}}
            @include('layout.partials.sidebar-layout._header')

            <div id="kt_app_content" class="app-content flex-column-fluid">
                
                {{-- KONTEN UTAMA: Tambahkan padding-top yang agresif di sini --}}
                <div id="kt_app_content_container" class="app-container container-xxl pt-15 pt-lg-20"
                     style="padding-left: 80px; padding-right: 80px; min-height: 100vh; background-color: #f0f7ff;">
                    
                    <div class="content flex-row-fluid" id="kt_content">
                        
                        {{-- Bagian Judul dan Tombol --}}
                        <div class="d-flex justify-content-between align-items-center mb-10">
                            <div>
                                <h1 class="fs-2hx fw-bolder mb-2" style="color: #2c4594;">Building List</h1>
                                <p class="text-muted fs-6">
                                    Select a building to view details of its condition and controls.
                                </p>
                            </div>

                            {{-- 1. PERBAIKAN TOMBOL ADD BUILDING (Satu baris & Hover Biru Penuh) --}}
                            <a href="#" 
                               class="btn fw-bold px-6 py-3 border border-dashed text-primary bg-white" 
                               style="border-color: #2c4594 !important; color: #2c4594; transition: all 0.2s ease;"
                               onmouseover="this.style.backgroundColor='#2c4594'; this.style.color='white';"
                               onmouseout="this.style.backgroundColor='white'; this.style.color='#2c4594';">
                                
                                {{-- Ikon Plus dalam Lingkaran Biru --}}
                                <span class="svg-icon svg-icon-5 me-1 text-white rounded-circle d-flex justify-content-center align-items-center" 
                                      style="width: 20px; height: 20px; background-color: #2c4594 !important; display: inline-flex;">
                                    <i class="ki-duotone ki-plus fs-4 text-white"></i> 
                                </span>
                                <span class="d-inline-block">Add Building</span>
                            </a>
                        </div>

                        {{-- Grid Daftar Gedung --}}
                        <div class="row g-6 g-xl-9">
                            @forelse ($buildings as $gedung)
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                                    <div class="building-card card card-custom h-100 shadow-sm border border-transparent overflow-hidden cursor-pointer position-relative" 
                                        onclick="document.getElementById('form-{{ $gedung->id }}').submit();"
                                        style="border-radius: 18px; transition: transform 0.2s ease-in-out; background-color: white;"
                                        onmouseover="this.style.transform='translateY(-5px)';"
                                        onmouseout="this.style.transform='translateY(0)';">
                                        
                                        <div class="card-header text-white p-3 fw-bolder fs-5"
                                            style="background-color: #2c4594; border-radius: 18px 18px 0 0;">
                                            {{ $gedung->building_name ?? 'Tower 1' }}
                                        </div>

                                        <div class="p-2" style="border: 8px solid #2c4594; border-top: none; height: 200px; overflow: hidden; position: relative;">
                                            <img src="{{ $gedung->foto_building ? asset('storage/' . $gedung->foto_building) : 'https://via.placeholder.com/300x200' }}" 
                                                alt="{{ $gedung->building_name ?? 'Tower' }}"
                                                class="w-100 h-100 object-fit-cover d-block"
                                            >
                                            
                                            {{-- 2. PERBAIKAN HOVER GAMBAR: Ikon Panah --}}
                                            <div class="arrow-overlay position-absolute bottom-0 end-0 m-4 p-2 text-white rounded-circle opacity-0"
                                                style="background-color: #2c4594 !important; transition: opacity 0.3s ease;">
                                                <i class="ki-duotone ki-arrow-right fs-3 text-white"></i>
                                            </div>

                                            <script>
                                                // JavaScript untuk efek hover pada setiap kartu
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const card = document.getElementById('form-{{ $gedung->id }}').closest('.building-card');
                                                    const overlay = card.querySelector('.arrow-overlay');
                                                    
                                                    // Gunakan event delegation atau pastikan script ini dijalankan setelah loop blade
                                                    if (card && overlay) {
                                                        card.addEventListener('mouseover', function() {
                                                            overlay.style.opacity = '1';
                                                        });
                                                        card.addEventListener('mouseout', function() {
                                                            overlay.style.opacity = '0';
                                                        });
                                                    }
                                                });
                                            </script>
                                        </div>

                                        <form id="form-{{ $gedung->id }}" method="POST" action="{{ route('selection.store') }}" style="display:none;">
                                            @csrf
                                            <input type="hidden" name="building_id" value="{{ $gedung->id }}">
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="col-12 text-center p-10 text-muted">
                                    Tidak ada gedung yang terdaftar saat ini. Silakan tambahkan gedung baru.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection