@extends('user.layouts.app')

@section('title', 'Cari Kamar')

@section('hide_page_header', true)

@section('content')

<style>
    .rooms-page .room-card {
        height: 100%;
        min-height: 520px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #ffffff;
    }

    .rooms-page .room-image-link {
        display: block;
        width: 100%;
        height: 260px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .rooms-page .room-image {
        width: 100%;
        height: 260px;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .rooms-page .room-content {
        flex: 1;
        min-height: 260px;
        display: flex;
        flex-direction: column;
    }

    .rooms-page .room-price {
        min-height: 38px;
    }

    .rooms-page .room-title {
        min-height: 24px;
    }

    .rooms-page .room-status {
        min-height: 28px;
    }

    .rooms-page .room-specs {
        min-height: 34px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .rooms-page .room-action {
        margin-top: auto;
    }

    @media (max-width: 575px) {
        .rooms-page .room-card {
            min-height: 500px;
        }

        .rooms-page .room-image-link,
        .rooms-page .room-image {
            height: 240px;
        }

        .rooms-page .room-content {
            min-height: 240px;
        }
    }
</style>

<div class="section rooms-page" style="padding-top: 140px;">
    <div class="container">
        <div class="row mb-5 align-items-center">
            <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                <h2 class="font-weight-bold text-primary heading">
                    Daftar Kamar
                </h2>

                <p class="text-dark mb-0">
                    Lihat daftar kamar, fasilitas, status ketersediaan, dan ajukan sewa jika kamar masih tersedia.
                </p>
            </div>

            <div class="col-12 col-lg-6 text-lg-end">
                <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-primary py-3 px-4">
                    Lihat Booking Saya
                </a>
            </div>
        </div>


        <div class="row g-3 mb-4" id="room-summary">
            @foreach([
                ['total', 'Total Kamar', 'primary'],
                ['available', 'Kamar Kosong', 'success'],
                ['occupied', 'Kamar Terisi', 'danger'],
                ['maintenance', 'Dalam Perbaikan', 'warning'],
                ['reserved', 'Sedang Dipesan', 'secondary'],
            ] as [$key, $label, $color])
                <div class="col-6 col-md">
                    <div class="border bg-white p-3 h-100"
                         style="border-top: 4px solid var(--bs-{{ $color }}) !important;">
                        <small class="text-muted d-block mb-2">
                            {{ $label }}
                        </small>
                        <h2 class="text-{{ $color }} fw-bold mb-0">
                            {{ $summary[$key] }}
                        </h2>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="border bg-white p-3 mb-5">
            <div class="fw-semibold mb-3">Filter Status Kamar</div>

            <div class="d-flex flex-wrap gap-2">
                @foreach([
                    'all' => 'Semua Kamar',
                    'available' => 'Kamar Kosong',
                    'occupied' => 'Kamar Terisi',
                    'maintenance' => 'Perbaikan',
                    'reserved' => 'Sedang Dipesan',
                ] as $key => $label)
                    <a href="{{ route('user.rooms.index', ['status' => $key]) }}"
                       class="btn {{ $status === $key ? 'btn-primary' : 'btn-outline-primary' }} px-3 py-2">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <small class="text-muted d-block mt-3">
                Menampilkan {{ $rooms->count() }} dari
                {{ $summary['total'] }} kamar.
            </small>
        </div>

        <div class="row align-items-stretch">

            @forelse($rooms as $room)

                <div class="col-12 col-sm-6 col-lg-4 mb-5 d-flex">
                    <div class="property-item room-card w-100">
                        <a href="#" class="img room-image-link" data-bs-toggle="modal" data-bs-target="#roomModal{{ $room->id }}">
                            <img
                                src="{{ $room->photo ? asset('storage/' . $room->photo) : asset('property-1.0.0/images/img_1.jpg') }}"
                                alt="Kamar {{ $room->room_number }}"
                                class="room-image"
                            >
                        </a>

                        <div class="property-content room-content">
                            <div class="price mb-2 room-price">
                                <span>
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <span class="d-block mb-2 text-black-50 room-title">
                                Kamar {{ $room->room_number }}
                            </span>

                            <div class="room-status mb-3">
                                <span class="badge bg-{{ $room->statusColor() }} {{ $room->statusColor() === 'warning' ? 'text-dark' : 'text-white' }} px-3 py-2">
                                    {{ $room->statusLabel() }}
                                </span>
                            </div>

                            <div class="specs room-specs mb-4">
                                <span class="d-flex align-items-center">
                                    <span class="icon-person me-2"></span>
                                    <span class="caption">
                                        {{ $room->capacity ?? '-' }} orang
                                    </span>
                                </span>

                                <span class="d-flex align-items-center">
                                    <span class="icon-home2 me-2"></span>
                                    <span class="caption">
                                        {{ $room->size ?? '-' }} m²
                                    </span>
                                </span>
                            </div>

                            <div class="room-action">
                                <button
                                    type="button"
                                    class="btn {{ $room->isAvailableForBooking() ? 'btn-primary' : 'btn-outline-primary' }} py-2 px-3 w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#roomModal{{ $room->id }}"
                                >
                                    @if($room->isAvailableForBooking())
                                        Lihat Detail
                                    @else
                                        Lihat Info
                                    @endif
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                @include('user.rooms.components.modal', ['room' => $room])

            @empty

                <div class="col-12">
                    <div class="box-feature text-center">
                        <span class="flaticon-house"></span>

                        <h3 class="mb-3">
                            Tidak Ada Kamar
                        </h3>

                        <p class="text-dark mb-0">
                            Tidak ada kamar yang sesuai dengan filter yang dipilih.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>
    </div>
</div>

@endsection