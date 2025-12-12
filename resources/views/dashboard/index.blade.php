@extends('layouts.app')

@section('title', 'Dashboard - Sistem Rawat Jalan RS')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <!-- Statistik Cards -->
    <div class="col-xl-3 col-md-6">
        <div class="card p-3 text-center">
            <div class="mb-2"><i class="fas fa-list-ol fa-2x" style="color:#27ae60;"></i></div>
            <div class="fw-semibold text-uppercase text-muted small mb-1">Antrian Hari Ini</div>
            <div class="fs-3 fw-bold" style="color:#27ae60;">{{ $antrianHariIni }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card p-3 text-center">
            <div class="mb-2"><i class="fas fa-clock fa-2x" style="color:#27ae60;"></i></div>
            <div class="fw-semibold text-uppercase text-muted small mb-1">Menunggu</div>
            <div class="fs-3 fw-bold" style="color:#27ae60;">{{ $antrianMenunggu }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card p-3 text-center">
            <div class="mb-2"><i class="fas fa-bell fa-2x" style="color:#27ae60;"></i></div>
            <div class="fw-semibold text-uppercase text-muted small mb-1">Dipanggil</div>
            <div class="fs-3 fw-bold" style="color:#27ae60;">{{ $antrianDipanggil }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card p-3 text-center">
            <div class="mb-2"><i class="fas fa-check fa-2x" style="color:#27ae60;"></i></div>
            <div class="fw-semibold text-uppercase text-muted small mb-1">Selesai</div>
            <div class="fs-3 fw-bold" style="color:#27ae60;">{{ $antrianSelesai }}</div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Grafik Antrian -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 fw-bold" style="color:#27ae60;">Grafik Antrian Per Jam</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="antrianChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Lainnya -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 fw-bold" style="color:#27ae60;">Statistik Lainnya</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-injured fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="small text-uppercase text-muted fw-semibold mb-1">Total Pasien</div>
                                <div class="fs-5 fw-bold" style="color:#27ae60;">{{ $totalPasien }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-md fa-2x text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="small text-uppercase text-muted fw-semibold mb-1">Dokter Aktif</div>
                                <div class="fs-5 fw-bold" style="color:#27ae60;">{{ $totalDokter }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-prescription-bottle fa-2x text-info"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="small text-uppercase text-muted fw-semibold mb-1">Resep Hari Ini</div>
                                <div class="fs-5 fw-bold" style="color:#27ae60;">{{ $resepHariIni }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="small text-uppercase text-muted fw-semibold mb-1">Pendapatan Hari Ini</div>
                                <div class="fs-5 fw-bold" style="color:#27ae60;">Rp {{ number_format($pembayaranHariIni, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Antrian Terbaru -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 fw-bold" style="color:#27ae60;">Antrian Terbaru</h6>
                <a href="{{ route('antrian.index') }}" class="btn btn-sm btn-primary" style="background:#27ae60; border:none;">
                    <i class="fas fa-eye me-1"></i>
                    Lihat Semua
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No. Antrian</th>
                                <th>Nama Pasien</th>
                                <th>Dokter</th>
                                <th>Status</th>
                                <th>Waktu Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($antrianTerbaru as $antrian)
                            <tr>
                                <td>
                                    <span class="badge" style="background:#27ae60; color:#fff; font-size:1em;">{{ $antrian->no_antrian }}</span>
                                </td>
                                <td>{{ $antrian->pasien->nama }}</td>
                                <td>{{ $antrian->dokter->nama }}</td>
                                <td>
                                    @switch($antrian->status)
                                        @case('menunggu')
                                            <span class="badge" style="background:#ffe082; color:#222;">Menunggu</span>
                                            @break
                                        @case('dipanggil')
                                            <span class="badge" style="background:#b2f7ef; color:#27ae60;">Dipanggil</span>
                                            @break
                                        @case('selesai')
                                            <span class="badge" style="background:#27ae60; color:#fff;">Selesai</span>
                                            @break
                                        @case('batal')
                                            <span class="badge bg-danger">Batal</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>{{ $antrian->created_at->format('H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada antrian hari ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Grafik Antrian
    const ctx = document.getElementById('antrianChart').getContext('2d');
    const antrianChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json(array_column($grafikAntrian, 'jam')),
            datasets: [{
                label: 'Jumlah Antrian',
                data: @json(array_column($grafikAntrian, 'jumlah')),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
</script>
@endsection
