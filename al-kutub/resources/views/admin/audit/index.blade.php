@extends('Template')

@section('isi')
<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="fw-bold text-dark">Audit Logs</h3>
            <p class="text-subtitle text-muted mb-0">Monitoring & Security tracking.</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="refreshAuditLogs()" class="btn btn-outline-primary shadow-sm btn-sm px-3">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
            <a href="{{ route('admin.audit.export') }}" class="btn btn-success shadow-sm btn-sm px-3">
                <i class="bi bi-download"></i> Export CSV
            </a>
        </div>
    </div>
</div>

<section class="row">
    <!-- Main Content Column -->
    <div class="col-12">
        <!-- Stats Cards Row -->
        <div class="row">
            <!-- Total Logs -->
            <div class="col-6 col-lg-3 col-md-6 mb-4">
                <div class="card animate-card border-0 text-white shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small mb-1">Total Logs</h6>
                                <h3 class="fw-bold mb-0 count-up" data-count="{{ $totalLogs ?? 0 }}">{{ number_format($totalLogs ?? 0) }}</h3>
                                <small class="opacity-75" style="font-size: 0.7rem;">All activities</small>
                            </div>
                            <div class="stats-icon bg-white bg-opacity-25 text-white" style="width: 45px; height: 45px;">
                                <i class="fas fa-history"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Logs -->
            <div class="col-6 col-lg-3 col-md-6 mb-4">
                <div class="card animate-card border-0 text-white shadow-lg" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small mb-1">Today</h6>
                                <h3 class="fw-bold mb-0 count-up" data-count="{{ $todayLogs ?? 0 }}">{{ number_format($todayLogs ?? 0) }}</h3>
                                <small class="opacity-75" style="font-size: 0.7rem;">24 hours</small>
                            </div>
                            <div class="stats-icon bg-white bg-opacity-25 text-white" style="width: 45px; height: 45px;">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Events -->
            <div class="col-6 col-lg-3 col-md-6 mb-4">
                <div class="card animate-card border-0 text-white shadow-lg" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small mb-1">Security</h6>
                                <h3 class="fw-bold mb-0 count-up" data-count="{{ $securityLogs ?? 0 }}">{{ number_format($securityLogs ?? 0) }}</h3>
                                <small class="opacity-75" style="font-size: 0.7rem;">Security events</small>
                            </div>
                            <div class="stats-icon bg-white bg-opacity-25 text-white" style="width: 45px; height: 45px;">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Actions -->
            <div class="col-6 col-lg-3 col-md-6 mb-4">
                <div class="card animate-card border-0 text-white shadow-lg" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small mb-1">Admin</h6>
                                <h3 class="fw-bold mb-0 count-up" data-count="{{ $adminLogs ?? 0 }}">{{ number_format($adminLogs ?? 0) }}</h3>
                                <small class="opacity-75" style="font-size: 0.7rem;">Admin actions</small>
                            </div>
                            <div class="stats-icon bg-white bg-opacity-25 text-white" style="width: 45px; height: 45px;">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('admin.audit.index') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-list"></i> All Logs
                            </a>
                            <a href="{{ route('admin.audit.security') }}" class="btn btn-danger btn-sm">
                                <i class="fas fa-shield-alt"></i> Security Events
                            </a>
                            <a href="{{ route('admin.audit.admin') }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-user-shield"></i> Admin Actions
                            </a>
                            <a href="{{ route('admin.audit.statistics') }}" class="btn btn-info btn-sm">
                                <i class="fas fa-chart-bar"></i> Statistics
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="card border-0 shadow-lg mb-4 rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-bottom border-light">
                <div class="d-flex align-items-center">
                    <div class="stats-icon bg-light-primary text-primary me-3" style="width: 40px; height: 40px; border-radius: 10px;">
                        <i class="fas fa-filter"></i>
                    </div>
                    <h6 class="mb-0 fw-bold">Filter Aktivitas</h6>
                </div>
            </div>
            <div class="card-body bg-light-soft p-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="action" class="form-label small fw-bold text-muted text-uppercase">Aksi</label>
                        <select class="form-select border-0 shadow-sm rounded-3" id="action" name="action">
                            <option value="">Semua Aksi</option>
                            @foreach($actions ?? [] as $act)
                                <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $act)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="user_id" class="form-label small fw-bold text-muted text-uppercase">Pengguna</label>
                        <select class="form-select border-0 shadow-sm rounded-3" id="user_id" name="user_id">
                            <option value="">Semua Pengguna</option>
                            @foreach($users ?? [] as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->username }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label small fw-bold text-muted text-uppercase">Dari</label>
                        <input type="date" class="form-control border-0 shadow-sm rounded-3" id="date_from" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label small fw-bold text-muted text-uppercase">Sampai</label>
                        <input type="date" class="form-control border-0 shadow-sm rounded-3" id="date_to" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="btn-group w-100 shadow-sm rounded-3 overflow-hidden">
                            <button type="submit" class="btn btn-primary border-0 py-2">
                                <i class="fas fa-search me-1"></i>
                            </button>
                            <a href="{{ route('admin.audit.index') }}" class="btn btn-white border-0 py-2" title="Reset">
                                <i class="fas fa-redo text-muted"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Audit Logs Table -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white py-4 border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-2 text-primary"></i>Daftar Log Aktivitas</h6>
                    <span class="badge bg-light-primary text-primary px-3 py-2 rounded-pill">
                        Total: {{ $auditLogs->total() }} Records
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light-soft">
                            <tr>
                                <th class="ps-4 py-3 text-uppercase small fw-bold text-muted border-0">ID</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted border-0">User & Info</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted border-0">Aksi</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted border-0">Model & Objek</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted border-0">Network</th>
                                <th class="py-3 text-uppercase small fw-bold text-muted border-0">Waktu</th>
                                <th class="pe-4 py-3 text-center text-uppercase small fw-bold text-muted border-0">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($auditLogs ?? [] as $log)
                                <tr>
                                    <td class="ps-4">
                                        <span class="text-muted fw-semibold">#{{ $log->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-light-primary rounded-circle me-2 p-1 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fas fa-user text-primary" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $log->user->username ?? 'System' }}</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">{{ $log->user->email ?? 'Automated Task' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($log->isSecurityAction())
                                            <span class="badge bg-light-danger text-danger border-0 px-2 py-1 rounded-3">
                                                <i class="fas fa-shield-alt me-1 small"></i>{{ ucwords(str_replace('_', ' ', $log->action)) }}
                                            </span>
                                        @elseif($log->isAdminAction())
                                            <span class="badge bg-light-warning text-warning border-0 px-2 py-1 rounded-3">
                                                <i class="fas fa-user-shield me-1 small"></i>{{ ucwords(str_replace('_', ' ', $log->action)) }}
                                            </span>
                                        @else
                                            <span class="badge bg-light-info text-info border-0 px-2 py-1 rounded-3">
                                                <i class="fas fa-info-circle me-1 small"></i>{{ ucwords(str_replace('_', ' ', $log->action)) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($log->model_type)
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-light text-dark fw-normal border px-2 py-1">
                                                    {{ class_basename($log->model_type) }}
                                                </span>
                                                <span class="ms-2 text-muted small">ID: #{{ $log->model_id }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-dark small"><i class="fas fa-network-wired me-1 opacity-50"></i> {{ $log->ip_address }}</div>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-medium">{{ optional($log->created_at)->format('d M Y') }}</div>
                                        <div class="text-muted" style="font-size: 0.7rem;">{{ optional($log->created_at)->format('H:i:s') }}</div>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <a href="{{ route('admin.audit.show', $log->id) }}" class="btn btn-sm btn-light-primary rounded-3 px-3">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-5 text-center">
                                        <div class="py-4">
                                            <i class="fas fa-history fa-3x text-muted mb-3 opacity-20"></i>
                                            <h6 class="text-muted">Tidak ada log aktivitas ditemukan</h6>
                                            <p class="text-muted small">Coba sesuaikan filter pencarian Anda.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(isset($auditLogs) && $auditLogs->hasPages())
                    <div class="card-footer bg-white py-4 border-0 d-flex justify-content-center">
                        {{ $auditLogs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
.animate-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.animate-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.stats-icon {
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.bg-light-primary { background-color: rgba(68, 161, 148, 0.1); }
.bg-light-warning { background-color: rgba(255, 193, 7, 0.1); }
.bg-light-danger { background-color: rgba(220, 53, 69, 0.1); }
.bg-light-info { background-color: rgba(13, 202, 240, 0.1); }
.bg-light-soft { background-color: #fcfcfc; }

.text-primary { color: var(--primary-color) !important; }
.btn-light-primary {
    background-color: rgba(68, 161, 148, 0.1);
    color: var(--primary-color);
    border: none;
}
.btn-light-primary:hover {
    background-color: var(--primary-color);
    color: white;
}
.btn-white {
    background-color: white;
    border: 1px solid #eee;
}


.count-up {
    font-size: 1.5rem;
    line-height: 1.2;
}

.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.table th {
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    font-size: 0.875rem;
}

.table td {
    vertical-align: middle;
    font-size: 0.875rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,0,0,.025);
}

/* Custom Pagination Styling */
.pagination {
    gap: 5px;
}

.pagination .page-item .page-link {
    border: none;
    border-radius: 10px !important;
    padding: 0.6rem 1rem;
    color: var(--text-color);
    background-color: #f8f9fa;
    font-weight: 500;
    transition: all 0.2s;
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color) !important;
    color: white !important;
    box-shadow: 0 4px 10px rgba(27, 94, 59, 0.2);
}

.pagination .page-item .page-link:hover:not(.active) {
    background-color: #e9ecef;
    color: var(--primary-color);
}

.pagination .page-item.disabled .page-link {
    background-color: transparent;
    opacity: 0.5;
}
</style>

<script>
function refreshAuditLogs() {
    location.reload();
}

// Animate numbers on page load
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.count-up');
    const speed = 200;

    counters.forEach(counter => {
        const animate = () => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText.replace(/,/g, '');
            const increment = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + increment).toLocaleString();
                setTimeout(animate, 1);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };

        animate();
    });
});
</script>
@endsection
