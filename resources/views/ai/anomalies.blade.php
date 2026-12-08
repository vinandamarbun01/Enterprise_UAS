@extends('layouts.app')

@section('title', 'Pemeriksaan Transaksi & Stok')
@section('page-title', 'Pemeriksaan Transaksi & Stok')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
            </div>
            <h4 class="fw-bold mb-1 mt-1">Pemeriksaan Transaksi & Stok</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Transaksi dengan diskon tidak wajar atau selisih stok yang besar ditandai untuk ditinjau admin.
            </p>
        </div>
        <form action="{{ route('ai.anomalies.scan') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-custom shadow-sm">
                <i class="bi bi-radar"></i> Pindai Seluruh Anomali Sekarang
            </button>
        </form>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">MENUNGGU REVIEW ADMIN</div>
                    <h4 class="fw-bold mb-1 text-danger">{{ $stats['pending'] }} Kasus</h4>
                    <small class="text-muted">Perlu tindakan verifikasi</small>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">RISIKO TINGGI (HIGH SEVERITY)</div>
                    <h4 class="fw-bold mb-1 text-danger">{{ $stats['high_risk'] }} Kasus</h4>
                    <small class="text-muted">Potensi kerugian besar</small>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-shield-x"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">TELAH DISELESAIKAN</div>
                    <h4 class="fw-bold mb-1 text-success">{{ $stats['resolved'] }} Kasus</h4>
                    <small class="text-muted">Sudah diverifikasi admin</small>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">TOTAL LOG ANOMALI</div>
                    <h4 class="fw-bold mb-1 text-dark">{{ $stats['total'] }} Kasus</h4>
                    <small class="text-muted">Akumulasi deteksi sistem</small>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-journal-text"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4">
        <form method="GET" action="{{ route('ai.anomalies') }}" class="row g-2 align-items-center">
            <div class="col-12 col-sm-6 col-md-4">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status Review</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Perlu Ditinjau (Pending)</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Telah Diverifikasi (Resolved)</option>
                    <option value="ignored" {{ request('status') == 'ignored' ? 'selected' : '' }}>Diabaikan (Wajar)</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
                <select name="severity" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Tingkat Risiko (Severity)</option>
                    <option value="high" {{ request('severity') == 'high' ? 'selected' : '' }}>Risiko Tinggi (High)</option>
                    <option value="medium" {{ request('severity') == 'medium' ? 'selected' : '' }}>Risiko Sedang (Medium)</option>
                    <option value="low" {{ request('severity') == 'low' ? 'selected' : '' }}>Risiko Rendah (Low)</option>
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-funnel"></i> Terapkan</button>
                @if(request()->hasAny(['status', 'severity']))
                    <a href="{{ route('ai.anomalies') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Anomalies Table -->
    <div class="card card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu Terdeteksi</th>
                        <th class="text-center">Tingkat Risiko</th>
                        <th>Judul & Deskripsi Anomali</th>
                        <th class="text-center">Skor Anomali</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anomalies as $anomaly)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $anomaly->created_at->format('d/m/Y H:i') }}</div>
                            <small class="text-muted">{{ $anomaly->created_at->diffForHumans() }}</small>
                        </td>
                        <td class="text-center">
                            @if($anomaly->severity === 'high')
                                <span class="badge bg-danger px-2 py-1"><i class="bi bi-fire me-1"></i>TINGGI</span>
                            @elseif($anomaly->severity === 'medium')
                                <span class="badge bg-warning text-dark px-2 py-1">SEDANG</span>
                            @else
                                <span class="badge bg-info px-2 py-1">RENDAH</span>
                            @endif
                        </td>
                        <td style="max-width: 420px;">
                            <div class="fw-bold text-dark">{{ $anomaly->title }}</div>
                            <div class="text-muted small">{{ $anomaly->description }}</div>
                            @if($anomaly->resolution_notes)
                                <div class="mt-1 small text-success fw-semibold">
                                    <i class="bi bi-check2-circle me-1"></i> Catatan Admin: {{ $anomaly->resolution_notes }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border font-monospace fs-6">
                                {{ number_format($anomaly->anomaly_score, 2) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($anomaly->status === 'pending')
                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Menunggu Review</span>
                            @elseif($anomaly->status === 'resolved')
                                <span class="badge bg-success"><i class="bi bi-check-all me-1"></i>Terverifikasi</span>
                            @else
                                <span class="badge bg-secondary">Diabaikan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($anomaly->status === 'pending')
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#resolveModal{{ $anomaly->id }}">
                                    <i class="bi bi-shield-check me-1"></i> Tinjau
                                </button>
                            @else
                                <small class="text-muted d-block">Oleh: {{ $anomaly->resolver->name ?? 'Admin' }}</small>
                            @endif
                        </td>
                    </tr>

                    <!-- Modal Resolve -->
                    <div class="modal fade" id="resolveModal{{ $anomaly->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('ai.anomalies.resolve', $anomaly) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tinjau Catatan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="p-3 bg-light rounded-3 mb-3">
                                            <div class="fw-bold text-dark mb-1">{{ $anomaly->title }}</div>
                                            <div class="small text-muted mb-2">{{ $anomaly->description }}</div>
                                            <div class="small">Skor Anomali: <strong>{{ $anomaly->anomaly_score }}</strong> &bull; Risiko: <strong class="text-uppercase text-danger">{{ $anomaly->severity }}</strong></div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Keputusan Admin</label>
                                            <div class="d-flex gap-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="action" id="actResolve{{ $anomaly->id }}" value="resolved" checked>
                                                    <label class="form-check-label fw-bold text-success" for="actResolve{{ $anomaly->id }}">
                                                        Selesaikan & Verifikasi (Wajar / Ditindak)
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="action" id="actIgnore{{ $anomaly->id }}" value="ignored">
                                                    <label class="form-check-label text-muted" for="actIgnore{{ $anomaly->id }}">
                                                        Abaikan (False Positive)
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Catatan Verifikasi Admin</label>
                                            <textarea name="notes" class="form-control" rows="3" placeholder="Masukkan alasan keputusan atau instruksi tindak lanjut..." required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary fw-bold">Simpan Keputusan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-shield-check text-success fs-1 d-block mb-2"></i>
                            Tidak ada anomali atau aktivitas mencurigakan yang terdeteksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($anomalies->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $anomalies->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

