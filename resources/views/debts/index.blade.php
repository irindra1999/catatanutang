@extends('layouts.app')

@section('title', 'Daftar Hutang')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Daftar Hutang</h4>
        <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addDebtModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Hutang
        </button>
    </div>

    <!-- Summary Header -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="card bg-danger bg-gradient text-white border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="small text-white-50 mb-0">Sisa Hutang Saya</p>
                            <h4 class="fw-bold mb-0">Rp {{ number_format($totalDebtMasuk, 0, ',', '.') }}</h4>
                            <small class="text-white-50">Dari total Rp {{ number_format($originalTotalDebtMasuk, 0, ',', '.') }}</small>
                        </div>
                        <i class="bi bi-wallet2 fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card bg-success bg-gradient text-white border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="small text-white-50 mb-0">Sisa Piutang</p>
                            <h4 class="fw-bold mb-0">Rp {{ number_format($totalDebtKeluar, 0, ',', '.') }}</h4>
                            <small class="text-white-50">Dari total Rp {{ number_format($originalTotalDebtKeluar, 0, ',', '.') }}</small>
                        </div>
                        <i class="bi bi-cash-coin fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3">
        @forelse($debts as $debt)
            <div class="col-12 col-md-6">
                <div class="card h-100 border-start border-4 {{ $debt->type == 'masuk' ? 'border-danger' : 'border-success' }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0">{{ $debt->name }}</h6>
                                <small class="text-muted">{{ $debt->date->format('d M Y') }}</small>
                            </div>
                            <span class="badge {{ $debt->status == 'lunas' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill">
                                {{ ucfirst($debt->status) }}
                            </span>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span>{{ $debt->type == 'masuk' ? 'Hutang ke' : 'Piutang dari' }}</span>
                                <span>{{ $debt->type == 'masuk' ? 'Hutang Masuk' : 'Hutang Keluar' }}</span>
                            </div>
                            <h5 class="fw-bold {{ $debt->type == 'masuk' ? 'text-danger' : 'text-success' }} mb-1">
                                Rp {{ number_format($debt->amount, 0, ',', '.') }}
                            </h5>
                            @if($debt->tenor)
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>Cicilan: Rp {{ number_format($debt->monthly_installment, 0, ',', '.') }}/bln</span>
                                    <span>Tenor: <strong>{{ $debt->remaining_tenor }}</strong>/{{ $debt->tenor }} bln</span>
                                </div>
                            @endif
                        </div>

                        @if($debt->status == 'belum lunas')
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Sisa: <strong class="text-danger">Rp {{ number_format($debt->remaining_amount, 0, ',', '.') }}</strong></span>
                                    @if($debt->due_day)
                                        <span>Jatuh Tempo: <strong>Tgl {{ $debt->due_day }}</strong></span>
                                    @endif
                                </div>
                                <div class="progress" style="height: 8px;">
                                    @php
                                        $percent = (($debt->amount - $debt->remaining_amount) / $debt->amount) * 100;
                                    @endphp
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $percent }}%" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                
                                <div class="mt-2 text-center">
                                    @if($debt->isPaidThisMonth())
                                        <span class="badge bg-success-subtle text-success w-100 py-2 border border-success">
                                            <i class="bi bi-check-circle-fill me-1"></i> Bulan ini sudah bayar
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger w-100 py-2 border border-danger">
                                            <i class="bi bi-exclamation-circle-fill me-1"></i> Bulan ini belum bayar
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($debt->description)
                            <p class="small text-muted mb-3">{{ $debt->description }}</p>
                        @endif

                        @if($debt->payments->count() > 0)
                            <div class="mb-3">
                                <button class="btn btn-sm btn-link text-decoration-none p-0 small" type="button" data-bs-toggle="collapse" data-bs-target="#payments-{{ $debt->id }}">
                                    <i class="bi bi-clock-history"></i> Riwayat Cicilan ({{ $debt->payments->count() }})
                                </button>
                                <div class="collapse mt-2" id="payments-{{ $debt->id }}">
                                    <div class="bg-light rounded p-2 small">
                                        @foreach($debt->payments->sortByDesc('date') as $payment)
                                            <div class="border-bottom border-white pb-1 mb-1">
                                                <div class="d-flex justify-content-between">
                                                    <span>{{ $payment->date->format('d/m/y') }}</span>
                                                    <span class="fw-bold text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                                </div>
                                                @if($payment->notes)
                                                    <div class="text-muted mt-1" style="font-size: 0.75rem; font-style: italic;">
                                                        <i class="bi bi-sticky me-1"></i>{{ $payment->notes }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex gap-2 mt-auto">
                            @if($debt->status == 'belum lunas')
                                <button type="button" class="btn btn-sm btn-outline-primary flex-grow-1 rounded-pill" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#payDebtModal" 
                                    data-id="{{ $debt->id }}"
                                    data-name="{{ $debt->name }}"
                                    data-remaining="{{ $debt->remaining_amount }}">
                                    Bayar / Cicil
                                </button>
                            @endif
                            <form action="{{ route('debts.destroy', $debt) }}" method="POST" class="flex-grow-1 d-grid">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card bg-light border-0">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-wallet2 display-1 text-muted mb-3"></i>
                        <h5>Belum ada catatan hutang</h5>
                        <p class="text-muted">Catat hutang atau piutangmu untuk pengelolaan keuangan yang lebih baik.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Hutang -->
<div class="modal fade" id="addDebtModal" tabindex="-1" aria-labelledby="addDebtModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="addDebtModalLabel">Tambah Catatan Hutang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('debts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenis Hutang</label>
                        <div class="d-flex gap-3">
                            <div class="form-check flex-grow-1 border rounded p-3 m-0">
                                <input class="form-check-input" type="radio" name="type" id="typeMasuk" value="masuk" checked>
                                <label class="form-check-label w-100" for="typeMasuk">
                                    Hutang Masuk <br> <small class="text-muted">Saya berhutang</small>
                                </label>
                            </div>
                            <div class="form-check flex-grow-1 border rounded p-3 m-0">
                                <input class="form-check-input" type="radio" name="type" id="typeKeluar" value="keluar">
                                <label class="form-check-label w-100" for="typeKeluar">
                                    Hutang Keluar <br> <small class="text-muted">Orang lain berhutang</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold">Nama Orang</label>
                        <input type="text" class="form-control rounded-3" id="name" name="name" required placeholder="Contoh: Budi">
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label small fw-bold">Jumlah Total</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">Rp</span>
                            <input type="text" class="form-control border-start-0 rounded-end-3 currency-input" id="amount_display" required placeholder="0">
                            <input type="hidden" name="amount" id="amount">
                        </div>
                        <small class="text-muted" id="amount_terbilang" style="font-size: 0.75rem;"></small>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="tenor" class="form-label small fw-bold">Tenor (Bulan)</label>
                            <input type="number" class="form-control rounded-3" id="tenor" name="tenor" placeholder="Misal: 12">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="due_day" class="form-label small fw-bold">Tgl Jatuh Tempo</label>
                            <input type="number" class="form-control rounded-3" id="due_day" name="due_day" min="1" max="31" placeholder="1-31">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label small fw-bold">Tanggal Mulai</label>
                        <input type="date" class="form-control rounded-3" id="date" name="date" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-0">
                        <label for="description" class="form-label small fw-bold">Catatan Tambahan (Opsional)</label>
                        <textarea class="form-control rounded-3" id="description" name="description" rows="2" placeholder="Catatan singkat..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-toggle="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bayar Hutang -->
<div class="modal fade" id="payDebtModal" tabindex="-1" aria-labelledby="payDebtModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="payDebtModalLabel">Bayar / Cicil Hutang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="payDebtForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info py-2 small border-0">
                        Pembayaran untuk: <strong id="payDebtName"></strong><br>
                        Sisa Hutang: <strong id="payDebtRemaining"></strong>
                    </div>
                    <div class="mb-3">
                        <label for="payAmount" class="form-label small fw-bold">Jumlah Bayar</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">Rp</span>
                            <input type="text" class="form-control border-start-0 rounded-end-3 currency-input" id="payAmount_display" required placeholder="0">
                            <input type="hidden" name="amount" id="payAmount">
                        </div>
                        <small class="text-muted" id="payAmount_terbilang" style="font-size: 0.75rem;"></small>
                    </div>
                    <div class="mb-3">
                        <label for="payDate" class="form-label small fw-bold">Tanggal Bayar</label>
                        <input type="date" class="form-control rounded-3" id="payDate" name="date" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-0">
                        <label for="payNotes" class="form-label small fw-bold">Catatan (Opsional)</label>
                        <textarea class="form-control rounded-3" id="payNotes" name="notes" rows="2" placeholder="Contoh: Cicilan pertama"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi Format Rupiah
        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '');
        }

        // Fungsi Terbilang Sederhana (Hanya untuk membantu visualisasi nol)
        function formatShortHuman(angka) {
            if (angka === 0) return '';
            if (angka >= 1000000000) return (angka / 1000000000).toFixed(1).replace('.0', '') + ' Miliar';
            if (angka >= 1000000) return (angka / 1000000).toFixed(1).replace('.0', '') + ' Juta';
            if (angka >= 1000) return (angka / 1000).toFixed(1).replace('.0', '') + ' Ribu';
            return angka;
        }

        // Apply to all currency-input
        const currencyInputs = document.querySelectorAll('.currency-input');
        currencyInputs.forEach(input => {
            input.addEventListener('input', function(e) {
                const hiddenInputId = this.id.replace('_display', '');
                const hiddenInput = document.getElementById(hiddenInputId);
                const terbilangId = hiddenInputId + '_terbilang';
                const terbilangElement = document.getElementById(terbilangId);
                
                // Ambil angka murni
                let rawValue = this.value.replace(/[^0-9]/g, '');
                let numericValue = parseInt(rawValue) || 0;
                
                // Set value ke hidden input untuk dikirim ke server
                hiddenInput.value = numericValue;
                
                // Format tampilan input
                this.value = formatRupiah(rawValue);
                
                // Tampilkan info "Juta/Miliar" untuk membantu
                if (terbilangElement) {
                    terbilangElement.textContent = numericValue > 0 ? '≈ ' + formatShortHuman(numericValue) : '';
                }
            });
        });

        const payDebtModal = document.getElementById('payDebtModal');
        if (payDebtModal) {
            payDebtModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                const remaining = button.getAttribute('data-remaining');
                
                const form = document.getElementById('payDebtForm');
                form.action = `/debts/${id}/pay`;
                
                document.getElementById('payDebtName').textContent = name;
                document.getElementById('payDebtRemaining').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(remaining);
                
                const amountDisplay = document.getElementById('payAmount_display');
                const amountHidden = document.getElementById('payAmount');
                const amountTerbilang = document.getElementById('payAmount_terbilang');
                
                // Set default value ke sisa hutang
                amountHidden.value = remaining;
                amountDisplay.value = formatRupiah(remaining.toString());
                amountTerbilang.textContent = '≈ ' + formatShortHuman(parseInt(remaining));
            });
        }
    });
</script>
@endsection
