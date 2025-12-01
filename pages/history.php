<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Scan</h5>
                <button class="btn btn-sm btn-light" onclick="clearHistory()">
                    <i class="fas fa-trash"></i> Hapus Semua
                </button>
            </div>
            <div class="card-body">
                <div id="historyContainer"></div>
                <div id="emptyHistory" class="text-center text-muted py-5" style="display: none;">
                    <i class="fas fa-inbox fa-4x mb-3"></i>
                    <p>Belum ada riwayat scan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-id-card"></i> Detail Data KTP</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="modalContent">
                    <!-- Content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success" onclick="exportDetailJSON()">
                    <i class="fas fa-download"></i> Export JSON
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentDetailData = null;

function loadHistory() {
    const history = JSON.parse(localStorage.getItem('ktp_history') || '[]');
    const container = document.getElementById('historyContainer');
    const emptyState = document.getElementById('emptyHistory');
    
    if (history.length === 0) {
        container.innerHTML = '';
        emptyState.style.display = 'block';
        return;
    }
    
    emptyState.style.display = 'none';
    container.innerHTML = history.map((item, index) => {
        const filledCount = Object.values(item.data).filter(v => v && v !== '').length;
        const percentage = Math.round((filledCount / 12) * 100);
        const badgeClass = item.success ? 'bg-success' : 'bg-danger';
        const progressClass = percentage >= 80 ? 'bg-success' : (percentage >= 50 ? 'bg-warning' : 'bg-danger');
        
        return `
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-calendar"></i> ${new Date(item.date).toLocaleString('id-ID')}
                    <span class="badge ${badgeClass} ms-2">
                        ${item.success ? 'Berhasil' : 'Gagal'}
                    </span>
                    <span class="badge bg-info ms-1">
                        ${filledCount}/12 field
                    </span>
                </div>
                <div>
                    <button class="btn btn-sm btn-primary" onclick="showDetail(${index})">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteHistory(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>NIK:</strong> ${item.data.nik || '-'}<br>
                        <strong>Nama:</strong> ${item.data.nama || '-'}<br>
                        <strong>TTL:</strong> ${item.data.ttl || '-'}<br>
                        <strong>Jenis Kelamin:</strong> ${item.data.jenis_kelamin || '-'}
                    </div>
                    <div class="col-md-6">
                        <strong>Kecamatan:</strong> ${item.data.kecamatan || '-'}<br>
                        <strong>Agama:</strong> ${item.data.agama || '-'}<br>
                        <strong>Status:</strong> ${item.data.status_perkawinan || '-'}<br>
                        <strong>Pekerjaan:</strong> ${item.data.pekerjaan || '-'}
                    </div>
                </div>
                <div class="progress mt-3" style="height: 25px;">
                    <div class="progress-bar ${progressClass}" role="progressbar" style="width: ${percentage}%">
                        ${percentage}% Complete
                    </div>
                </div>
            </div>
        </div>
        `;
    }).join('');
}

function showDetail(index) {
    const history = JSON.parse(localStorage.getItem('ktp_history') || '[]');
    const item = history[index];
    currentDetailData = item.data;
    
    const modalContent = document.getElementById('modalContent');
    const fields = [
        { key: 'nik', label: 'NIK' },
        { key: 'nama', label: 'Nama Lengkap' },
        { key: 'ttl', label: 'Tempat/Tanggal Lahir' },
        { key: 'jenis_kelamin', label: 'Jenis Kelamin' },
        { key: 'alamat', label: 'Alamat' },
        { key: 'rt_rw', label: 'RT/RW' },
        { key: 'kelurahan', label: 'Kelurahan/Desa' },
        { key: 'kecamatan', label: 'Kecamatan' },
        { key: 'agama', label: 'Agama' },
        { key: 'status_perkawinan', label: 'Status Perkawinan' },
        { key: 'pekerjaan', label: 'Pekerjaan' },
        { key: 'kewarganegaraan', label: 'Kewarganegaraan' }
    ];
    
    modalContent.innerHTML = fields.map(field => {
        const value = item.data[field.key] || '-';
        const isEmpty = !value || value === '-';
        const cardClass = isEmpty ? 'border-danger' : 'border-success';
        const bgClass = isEmpty ? 'bg-light' : 'bg-success bg-opacity-10';
        
        return `
        <div class="col-md-6 mb-3">
            <div class="card ${cardClass} ${bgClass}">
                <div class="card-body p-3">
                    <small class="text-muted d-block mb-1">${field.label}</small>
                    <strong class="${isEmpty ? 'text-danger' : 'text-success'}">${value}</strong>
                </div>
            </div>
        </div>
        `;
    }).join('');
    
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}

function exportDetailJSON() {
    if (!currentDetailData) return;
    
    const dataStr = JSON.stringify(currentDetailData, null, 2);
    const blob = new Blob([dataStr], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'ktp_detail_' + Date.now() + '.json';
    a.click();
    URL.revokeObjectURL(url);
}

function deleteHistory(index) {
    if (confirm('Hapus riwayat ini?')) {
        const history = JSON.parse(localStorage.getItem('ktp_history') || '[]');
        history.splice(index, 1);
        localStorage.setItem('ktp_history', JSON.stringify(history));
        loadHistory();
    }
}

function clearHistory() {
    if (confirm('Hapus semua riwayat?')) {
        localStorage.removeItem('ktp_history');
        loadHistory();
    }
}

document.addEventListener('DOMContentLoaded', loadHistory);
</script>
