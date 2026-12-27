@extends('user.layouts.app')

@section('title', 'Pembayaran Saya')

@section('hide_page_header', true)

@section('content')

<style>
    .payment-page {
        background: #f8fbfb;
    }

    .payment-toolbar {
        background: #ffffff;
        border: 1px solid #e7eeee;
        padding: 22px 24px;
        margin-bottom: 24px;
    }

    .transaction-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .transaction-item {
        background: #ffffff;
        border: 1px solid #e7eeee;
        padding: 20px 22px;
        transition: 0.2s ease;
    }

    .transaction-item:hover {
        box-shadow: 0 12px 28px rgba(0, 85, 85, 0.08);
        transform: translateY(-2px);
    }

    .transaction-icon {
        width: 46px;
        height: 46px;
        background: #eaf6f6;
        color: #005555;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .transaction-code {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2px;
    }

    .transaction-meta {
        font-size: 13px;
        color: #7a8b8b;
    }

    .transaction-amount {
        font-size: 22px;
        font-weight: 800;
        color: #005555;
        line-height: 1.2;
        text-align: right;
    }

    .transaction-detail {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #eef3f3;
    }

    .transaction-label {
        display: block;
        font-size: 12px;
        color: #7a8b8b;
        margin-bottom: 4px;
    }

    .transaction-value {
        display: block;
        font-size: 14px;
        color: #1f2937;
        font-weight: 700;
    }

    .transaction-proof {
        width: 54px;
        height: 54px;
        object-fit: cover;
        border: 1px solid #e7eeee;
        background: #f8fbfb;
    }

    .transaction-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #eef3f3;
    }

    @media (max-width: 991px) {
        .transaction-detail {
            grid-template-columns: repeat(2, 1fr);
        }

        .transaction-amount {
            text-align: left;
            font-size: 20px;
        }
    }

    @media (max-width: 575px) {
        .payment-toolbar {
            padding: 20px;
        }

        .transaction-item {
            padding: 18px;
        }

        .transaction-detail {
            grid-template-columns: 1fr;
        }

        .transaction-action {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="section payment-page" style="padding-top: 140px;">
    <div class="container">

        <div class="payment-toolbar">
            <div class="row align-items-center">
                <div class="col-12 col-lg-7 mb-3 mb-lg-0">
                    <h2 class="font-weight-bold text-primary heading mb-2">
                        Riwayat Pembayaran
                    </h2>

                    <p class="text-dark mb-0">
                        Lihat daftar transaksi pembayaran kamar, status verifikasi, dan bukti pembayaran yang sudah dikirim.
                    </p>
                </div>

                <div class="col-12 col-lg-5 text-lg-end">
                    <a href="{{ route('user.payments.create') }}" class="btn btn-primary text-white py-2 px-4">
                        Upload Bukti Pembayaran
                    </a>
                </div>
            </div>
        </div>

        
<style>
.dp-settlement {
    background: #fff;
    border: 1px solid #e1ece9;
    border-top: 4px solid #005555;
    padding: 30px;
    margin-bottom: 28px;
    animation: dpEnter .45s ease both;
}

.dp-settlement h4 {
    color: #00204a;
    font-weight: 700;
}

.dp-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin: 25px 0;
}

.dp-summary span {
    color: #71817e;
    font-size: 14px;
    display: block;
    margin-bottom: 7px;
}

.dp-summary strong {
    color: #005555;
    font-size: 20px;
}

.dp-time-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    padding: 22px;
    background: #eef8f5;
    border-left: 4px solid #005555;
    margin-bottom: 20px;
}

.dp-clock {
    font-size: 32px;
    font-weight: 700;
    color: #005555;
    letter-spacing: 2px;
    font-variant-numeric: tabular-nums;
}

.dp-form details {
    margin-top: 18px;
}

.dp-form summary {
    list-style: none;
    cursor: pointer;
    display: inline-block;
}

.dp-form summary::-webkit-details-marker {
    display: none;
}

.dp-form details[open] .dp-form-content {
    animation: dpEnter .35s ease both;
}

.dp-form-content {
    padding-top: 24px;
}

@keyframes dpEnter {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media(max-width: 767px) {
    .dp-settlement {
        padding: 20px;
    }

    .dp-summary {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .dp-clock {
        font-size: 26px;
    }
}

@media(prefers-reduced-motion: reduce) {
    .dp-settlement,
    .dp-form-content {
        animation: none !important;
    }
}
</style>

@if($errors->any())
    <div class="alert alert-danger" role="alert">
        {{ $errors->first() }}
    </div>
@endif

@foreach($payments->where('is_dp', true)->where('status', 'verified') as $dp)

    @php
        $booking = $dp->booking;

        $settlement = $payments->first(
            fn ($item) =>
                $item->booking_id == $dp->booking_id
                && $item->installment === 2
        );

        $deadline = $dp->balance_due_at;
    @endphp

    @if($booking && $booking->status === 'pending' && $deadline)

    <section class="dp-settlement">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>
                <h4 class="mb-2">
                    Pelunasan Kamar {{ $booking->room->room_number }}
                </h4>

                <span class="text-muted">
                    Pemesanan #{{ $booking->id }}
                    · Pembayaran bulan pertama
                </span>
            </div>

            <span class="badge bg-success px-3 py-2">
                DP Terverifikasi
            </span>

        </div>

        <div class="dp-summary">

            <div>
                <span>Harga Sewa Bulanan</span>
                <strong>
                    Rp {{ number_format($booking->monthlyRent(), 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>DP Sudah Dibayar</span>
                <strong>
                    Rp {{ number_format($dp->amount, 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>Sisa Pelunasan</span>
                <strong>
                    Rp {{ number_format($booking->monthlyRent() - $dp->amount, 0, ',', '.') }}
                </strong>
            </div>

        </div>

        @if($settlement?->status === 'pending')

            <div class="alert alert-warning mb-0">
                <strong>Menunggu Verifikasi Pelunasan</strong>
                <br>
                Bukti pelunasan sudah diterima.
                Silakan tunggu verifikasi admin.
            </div>

        @elseif($deadline->isPast())

            <div class="alert alert-danger mb-0">
                <strong>Batas Pelunasan Berakhir</strong>
                <br>
                Silakan hubungi admin untuk menindaklanjuti
                pemesanan dan uang muka Anda.
            </div>

        @elseif(!$settlement || $settlement->status === 'rejected')

            <div class="dp-time-area">

                <div>
                    <strong class="text-primary">
                        Batas Waktu Pelunasan
                    </strong>

                    <div class="mt-2 text-dark">
                        {{ $deadline->copy()->timezone('Asia/Makassar')->format('d/m/Y H:i:s') }}
                        WITA
                    </div>

                    <small class="text-muted">
                        Maksimal 3 × 24 jam sejak DP diverifikasi.
                    </small>
                </div>

                <div>
                    <small class="text-muted">
                        Sisa Waktu
                    </small>

                    <div
                        class="dp-clock"
                        data-dp-countdown="{{ max(0, $deadline->timestamp - now()->timestamp) }}"
                    >
                        --:--:--
                    </div>

                    <small class="text-muted">
                        Jam : Menit : Detik
                    </small>
                </div>

            </div>

            @if($settlement?->status === 'rejected')
                <div class="alert alert-danger">
                    <strong>Pelunasan ditolak.</strong>
                    {{ $settlement->note }}
                    Silakan unggah kembali bukti pembayaran.
                </div>
            @endif

            <div class="dp-form">

                <details>

                    <summary class="btn btn-primary text-white py-3 px-4">
                        Lunasi Sekarang
                    </summary>

                    <div class="dp-form-content">

                        <h5 class="text-primary fw-bold mb-3">
                            Form Pelunasan
                        </h5>

                        <p>
                            Silakan transfer sebesar
                            <strong class="text-primary">
                                Rp {{ number_format($booking->monthlyRent() - $dp->amount, 0, ',', '.') }}
                            </strong>
                            ke rekening berikut.
                        </p>

                        <div class="alert alert-light border rounded-0">
                                                <strong class="d-block mb-2">
                                                    Rekening Tujuan
                                                </strong>

                                                <p class="text-dark mb-1">
                                                    Bank: <strong>BCA</strong>
                                                </p>

                                                <p class="text-dark mb-1">
                                                    No. Rekening: <strong>827351492608</strong>
                                                </p>

                                                <p class="text-dark mb-0">
                                                    Atas Nama: <strong>Kosan Darussalam</strong>
                                                </p>
                                            </div>

                        <form
                            method="POST"
                            action="{{ route('user.payments.store') }}"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="booking_id"
                                value="{{ $booking->id }}"
                            >

                            <input
                                type="hidden"
                                name="pay_balance"
                                value="1"
                            >

                            <input
                                type="hidden"
                                name="payment_method"
                                value="bank_transfer"
                            >

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label"
                                           for="sender-{{ $dp->id }}">
                                        Nama Pengirim
                                    </label>

                                    <input
                                        id="sender-{{ $dp->id }}"
                                        type="text"
                                        name="sender_name"
                                        class="form-control rounded-0"
                                        placeholder="Masukkan nama pengirim"
                                        maxlength="255"
                                        required
                                    >
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label"
                                           for="bank-{{ $dp->id }}">
                                        Bank / Aplikasi Pengirim
                                    </label>

                                    <input
                                        id="bank-{{ $dp->id }}"
                                        type="text"
                                        name="sender_bank"
                                        class="form-control rounded-0"
                                        placeholder="BCA, BRI, DANA, OVO"
                                        maxlength="255"
                                        required
                                    >
                                </div>

                                <div class="col-12 mb-4">
                                    <label class="form-label"
                                           for="proof-{{ $dp->id }}">
                                        Upload Bukti Pelunasan
                                    </label>

                                    <input
                                        id="proof-{{ $dp->id }}"
                                        type="file"
                                        name="payment_proof"
                                        class="form-control rounded-0"
                                        accept="image/jpeg,image/png,image/webp"
                                        required
                                    >

                                    <small class="text-muted">
                                        Format JPG, PNG, atau WEBP.
                                        Maksimal 2 MB.
                                    </small>
                                </div>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary py-3 px-4"
                            >
                                Kirim Bukti Pelunasan
                            </button>

                        </form>
                    </div>

                </details>

            </div>

        @endif

    </section>

    @endif

@endforeach

<script>
document.querySelectorAll('[data-dp-countdown]').forEach(function(clock) {

    const seconds = Number(clock.dataset.dpCountdown);

    const deadline = Date.now() + seconds * 1000;

    function updateCountdown() {

        const remaining = Math.max(
            0,
            Math.ceil((deadline - Date.now()) / 1000)
        );

        const hours = Math.floor(remaining / 3600);
        const minutes = Math.floor((remaining % 3600) / 60);
        const secs = remaining % 60;

        clock.textContent = [
            hours,
            minutes,
            secs
        ].map(function(value) {
            return String(value).padStart(2, '0');
        }).join(':');

        if (remaining <= 86400) {
            clock.style.color = '#dc3545';
        }

        if (remaining <= 0) {

            clock.textContent = 'Waktu Habis';

            const section = clock.closest('.dp-settlement');

            const form = section.querySelector('.dp-form');

            if (form) {
                form.hidden = true;
            }

            const message = document.createElement('div');

            message.className = 'alert alert-danger';
            message.textContent =
                'Batas pelunasan berakhir. Silakan hubungi admin.';

            section.appendChild(message);

            return;
        }

        setTimeout(updateCountdown, 1000);
    }

    updateCountdown();
});
</script>


<div class="transaction-list">

            @forelse ($payments as $payment)

                <div class="transaction-item">

                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div class="d-flex align-items-center gap-3">
                            <div class="transaction-icon">
                                @if($payment->payment_method === 'qris')
                                    QRIS
                                @elseif($payment->payment_method === 'bank_transfer')
                                    TF
                                @elseif($payment->payment_method === 'cod')
                                    COD
                                @else
                                    PAY
                                @endif
                            </div>

                            <div>
                                <div class="transaction-code">
                                    PAY-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}
                                </div>

                                <div class="transaction-meta">
                                    {{ $payment->stageLabel() }} · Booking #{{ $payment->booking->id ?? '-' }} · Kamar {{ $payment->booking->room->room_number ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="transaction-amount mb-2">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </div>

                            <div class="text-lg-end">
                                @if($payment->status === 'pending')
                                    <span class="badge bg-warning text-dark rounded-0">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($payment->status === 'verified')
                                    <span class="badge bg-success rounded-0">{{ $payment->isDownPayment()
        ? 'DP Terverifikasi'
        : ($payment->isSettlement()
            ? 'Pelunasan Berhasil'
            : 'Berhasil') }}</span>
                                @elseif($payment->status === 'rejected')
                                    <span class="badge bg-danger rounded-0">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary rounded-0">
                                        {{ $payment->status }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="transaction-detail">
                        <div>
                            <span class="transaction-label">
                                Metode
                            </span>

                            <span class="transaction-value">
                                @if($payment->payment_method === 'qris')
                                    QRIS
                                @elseif($payment->payment_method === 'bank_transfer')
                                    Transfer Bank
                                @elseif($payment->payment_method === 'cod')
                                    COD
                                @else
                                    -
                                @endif
                            </span>
                        </div>

                        <div>
                            <span class="transaction-label">
                                Pengirim
                            </span>

                            <span class="transaction-value">
                                @if($payment->payment_method === 'cod')
                                    Bayar di Tempat
                                @elseif($payment->payment_method === 'qris')
                                    QRIS
                                @else
                                    {{ $payment->sender_name ?? '-' }}
                                @endif
                            </span>
                        </div>

                        <div>
                            <span class="transaction-label">
                                Bank / Aplikasi
                            </span>

                            <span class="transaction-value">
                                @if($payment->payment_method === 'cod')
                                    -
                                @elseif($payment->payment_method === 'qris')
                                    QRIS
                                @else
                                    {{ $payment->sender_bank ?? '-' }}
                                @endif
                            </span>
                        </div>

                        <div>
                            <span class="transaction-label">
                                Tanggal
                            </span>

                            <span class="transaction-value">
                                {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->timezone('Asia/Makassar')->format('d M Y H:i') . ' WITA' : '-' }}
                            </span>
                        </div>
                    </div>

                    @if($payment->note)
                        <div class="alert alert-light border rounded-0 mt-3 mb-0">
                            <strong class="d-block mb-1">
                                Catatan Admin
                            </strong>

                            <p class="text-dark mb-0">
                                {{ $payment->note }}
                            </p>
                        </div>
                    @endif

                    <div class="transaction-action">
                        <div class="d-flex align-items-center gap-3">
                            @if($payment->payment_proof)
                                <img 
                                    src="{{ asset('storage/' . $payment->payment_proof) }}" 
                                    alt="Bukti Pembayaran"
                                    class="transaction-proof"
                                >

                                <div>
                                    <span class="d-block transaction-label">
                                        Bukti Pembayaran
                                    </span>

                                    <span class="transaction-value">
                                        Tersedia
                                    </span>
                                </div>
                            @else
                                <div>
                                    <span class="d-block transaction-label">
                                        Bukti Pembayaran
                                    </span>

                                    <span class="transaction-value">
                                        @if($payment->payment_method === 'cod')
                                            Tidak diperlukan
                                        @else
                                            Belum ada
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @if($payment->payment_proof)
                                <button 
                                    type="button" 
                                    class="btn btn-primary py-2 px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#paymentProofModal{{ $payment->id }}"
                                >
                                    Lihat Bukti
                                </button>
                            @else
                                @if($payment->payment_method === 'cod')
                                    <button type="button" class="btn btn-outline-primary py-2 px-3" disabled>
                                        COD
                                    </button>
                                @else
                                    <button type="button" class="btn btn-outline-primary py-2 px-3" disabled>
                                        Bukti Tidak Ada
                                    </button>
                                @endif
                            @endif

                            @if($payment->status === 'rejected' && $payment->installment === 1)
                                <a href="{{ route('user.payments.create') }}" class="btn btn-outline-primary py-2 px-3">
                                    Upload Ulang
                                </a>
                            @endif
                        </div>
                    </div>

                </div>

                @if($payment->payment_proof)
                    <div class="modal fade" id="paymentProofModal{{ $payment->id }}" tabindex="-1" aria-labelledby="paymentProofModalLabel{{ $payment->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content rounded-0">
                                <div class="modal-header">
                                    <div>
                                        <h5 class="modal-title" id="paymentProofModalLabel{{ $payment->id }}">
                                            Bukti Pembayaran PAY-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}
                                        </h5>

                                        <small class="text-muted">
                                            Booking #{{ $payment->booking->id ?? '-' }} - Kamar {{ $payment->booking->room->room_number ?? '-' }}
                                        </small>
                                    </div>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>

                                <div class="modal-body text-center">
                                    <img 
                                        src="{{ asset('storage/' . $payment->payment_proof) }}" 
                                        alt="Bukti Pembayaran"
                                        class="img-fluid"
                                        style="max-height: 75vh;"
                                    >
                                </div>

                                <div class="modal-footer">
                                    <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank" class="btn btn-primary text-white py-2 px-4">
                                        Buka Gambar
                                    </a>

                                    <button type="button" class="btn btn-outline-primary py-2 px-4" data-bs-dismiss="modal">
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            @empty

                <div class="box-feature text-center">
                    <span class="flaticon-building"></span>

                    <h3 class="mb-3">
                        Belum Ada Pembayaran
                    </h3>

                    <p class="text-dark mb-4">
                        Kamu belum memiliki transaksi pembayaran. Setelah melakukan booking kamar, transaksi akan tampil di halaman ini.
                    </p>

                    <a href="{{ route('user.rooms.index') }}" class="btn btn-primary text-white py-3 px-4 mb-2">
                        Cari Kamar
                    </a>

                    <a href="{{ route('user.payments.create') }}" class="btn btn-outline-primary py-3 px-4 mb-2">
                        Upload Bukti
                    </a>
                </div>

            @endforelse

        </div>

    </div>
</div>

@endsection