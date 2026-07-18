@extends('user.layouts.app')

@section('title', 'Ajukan Booking')

@section('page_header', 'Ajukan Booking Kamar')

@section('page_subtitle', 'Data booking dan pembayaran awal akan langsung terhubung otomatis.')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($rooms->isEmpty())
            <div class="alert alert-warning mb-0">
                Belum ada kamar tersedia untuk dibooking.
            </div>
        @else
            <form action="{{ route('user.bookings.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <h5 class="mb-3">Data Pemesanan</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Kamar</label>
                    <select name="room_id" id="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kamar --</option>
                        @foreach($rooms as $room)
                            <option
                                value="{{ $room->id }}"
                                data-price="{{ (float) $room->price }}"
                                {{ old('room_id', $selectedRoomId ?? '') == $room->id ? 'selected' : '' }}
                            >
                                Kamar {{ $room->room_number }} - Rp{{ number_format($room->price, 0, ',', '.') }}/bulan
                            </option>
                        @endforeach
                    </select>
                    @error('room_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Masuk</label>
                        <input
                            type="date"
                            name="check_in_date"
                            class="form-control @error('check_in_date') is-invalid @enderror"
                            value="{{ old('check_in_date') }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >
                        @error('check_in_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Durasi Sewa</label>
                        <input
                            type="number"
                            name="duration_month"
                            id="duration_month"
                            class="form-control @error('duration_month') is-invalid @enderror"
                            value="{{ old('duration_month', 1) }}"
                            min="1"
                            max="36"
                            required
                        >
                        @error('duration_month')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Maksimal 36 bulan.</small>
                    </div>
                </div>

                <div class="alert alert-light border mb-4">
                    <div class="d-flex justify-content-between gap-3">
                        <span>Total kontrak otomatis</span>
                        <strong id="contract_total">Rp0</strong>
                    </div>
                    <div class="d-flex justify-content-between gap-3 mt-2">
                        <span>Pembayaran awal</span>
                        <strong id="initial_payment">Rp0</strong>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Pembayaran awal dihitung sebesar biaya satu bulan. Nilai final dihitung ulang oleh sistem.
                    </small>
                </div>

                <hr class="my-4">
                <h5 class="mb-3">Metode Pembayaran Awal</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Metode Pembayaran</label>
                    <select
                        name="payment_method"
                        id="payment_method"
                        class="form-select @error('payment_method') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Metode --</option>
                        <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                            Transfer Bank
                        </option>
                        <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>
                            QRIS
                        </option>
                        <option value="cod" {{ old('payment_method') === 'cod' ? 'selected' : '' }}>
                            COD / Bayar di Tempat
                        </option>
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div id="online_payment_fields">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Pengirim</label>
                            <input
                                type="text"
                                name="sender_name"
                                id="sender_name"
                                class="form-control @error('sender_name') is-invalid @enderror"
                                value="{{ old('sender_name', auth()->user()->name) }}"
                                maxlength="255"
                            >
                            @error('sender_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3" id="sender_bank_wrapper">
                            <label class="form-label fw-semibold">Bank / Aplikasi Pengirim</label>
                            <input
                                type="text"
                                name="sender_bank"
                                id="sender_bank"
                                class="form-control @error('sender_bank') is-invalid @enderror"
                                value="{{ old('sender_bank') }}"
                                placeholder="Contoh: BCA, BRI, DANA"
                                maxlength="255"
                            >
                            @error('sender_bank')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bukti Pembayaran</label>
                        <input
                            type="file"
                            name="payment_proof"
                            id="payment_proof"
                            class="form-control @error('payment_proof') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp"
                        >
                        <small class="text-muted">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        @error('payment_proof')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div id="cod_notice" class="alert alert-info d-none">
                    Untuk COD, bukti pembayaran tidak perlu diunggah. Admin akan memverifikasi setelah pembayaran diterima.
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        Ajukan Booking dan Pembayaran
                    </button>

                    <a href="{{ route('user.rooms.index') }}" class="btn btn-light">
                        Kembali
                    </a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const room = document.getElementById('room_id');
        const duration = document.getElementById('duration_month');
        const contractTotal = document.getElementById('contract_total');
        const initialPayment = document.getElementById('initial_payment');
        const paymentMethod = document.getElementById('payment_method');
        const onlineFields = document.getElementById('online_payment_fields');
        const codNotice = document.getElementById('cod_notice');
        const senderName = document.getElementById('sender_name');
        const senderBank = document.getElementById('sender_bank');
        const senderBankWrapper = document.getElementById('sender_bank_wrapper');
        const paymentProof = document.getElementById('payment_proof');

        const rupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        });

        function updateTotals() {
            const selected = room?.options[room.selectedIndex];
            const price = Number(selected?.dataset.price || 0);
            const months = Math.max(1, Number(duration?.value || 1));

            if (contractTotal) contractTotal.textContent = rupiah.format(price * months);
            if (initialPayment) initialPayment.textContent = rupiah.format(price);
        }

        function updatePaymentFields() {
            const method = paymentMethod?.value || '';
            const isCod = method === 'cod';
            const isBank = method === 'bank_transfer';
            const requiresProof = method === 'bank_transfer' || method === 'qris';

            onlineFields?.classList.toggle('d-none', isCod);
            codNotice?.classList.toggle('d-none', !isCod);
            senderBankWrapper?.classList.toggle('d-none', method === 'qris');

            if (senderName) senderName.required = requiresProof;
            if (senderBank) senderBank.required = isBank;
            if (paymentProof) paymentProof.required = requiresProof;
        }

        room?.addEventListener('change', updateTotals);
        duration?.addEventListener('input', updateTotals);
        paymentMethod?.addEventListener('change', updatePaymentFields);

        updateTotals();
        updatePaymentFields();
    });
</script>
@endpush
