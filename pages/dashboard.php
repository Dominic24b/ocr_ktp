<div class="row">
    <div class="col-12 mb-4">
        <div class="alert alert-info">
            <h5 class="mb-2"><i class="fas fa-info-circle"></i>SELAMAT DATANG DI OCR KTP</h5>
            <p class="mb-0">Aplikasi OCR untuk membaca data KTP Indonesia secara otomatis menggunakan teknologi Tesseract OCR.</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-md-4 mb-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h3 id="total-scans">0</h3>
            <p><i class="fas fa-chart-line"></i> Total Scan</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3 id="today-scans">0</h3>
            <p><i class="fas fa-calendar-day"></i> Scan Hari Ini</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3 id="success-rate">0%</h3>
            <p><i class="fas fa-check-circle"></i> Tingkat Keberhasilan</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="?page=upload" class="btn btn-lg btn-outline-primary w-100 p-4 text-decoration-none">
                            <i class="fas fa-upload fa-3x mb-3 d-block"></i>
                            <h5 class="mb-2">Upload File KTP</h5>
                            <p class="text-muted mb-0 small">Upload foto KTP dari komputer</p>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="?page=camera" class="btn btn-lg btn-outline-success w-100 p-4 text-decoration-none">
                            <i class="fas fa-camera fa-3x mb-3 d-block"></i>
                            <h5 class="mb-2">Scan dengan Kamera</h5>
                            <p class="text-muted mb-0 small">Ambil foto KTP langsung dengan webcam</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-star"></i> Fitur Aplikasi</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-3 col-6 text-center">
                        <i class="fas fa-robot fa-3x text-primary mb-3 d-block"></i>
                        <h6 class="mb-2">OCR Otomatis</h6>
                        <small class="text-muted">Ekstraksi data KTP otomatis</small>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <i class="fas fa-image fa-3x text-success mb-3 d-block"></i>
                        <h6 class="mb-2">Preprocessing</h6>
                        <small class="text-muted">Optimasi gambar otomatis</small>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <i class="fas fa-check-double fa-3x text-info mb-3 d-block"></i>
                        <h6 class="mb-2">Validasi Data</h6>
                        <small class="text-muted">Validasi format NIK & data</small>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <i class="fas fa-download fa-3x text-warning mb-3 d-block"></i>
                        <h6 class="mb-2">Export Data</h6>
                        <small class="text-muted">Export ke JSON/CSV</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Load statistics
document.addEventListener('DOMContentLoaded', function() {
    const history = JSON.parse(localStorage.getItem('ktp_history') || '[]');
    const today = new Date().toDateString();
    const todayScans = history.filter(h => new Date(h.date).toDateString() === today);
    const successScans = history.filter(h => h.success);
    
    document.getElementById('total-scans').textContent = history.length;
    document.getElementById('today-scans').textContent = todayScans.length;
    document.getElementById('success-rate').textContent = 
        history.length > 0 ? Math.round((successScans.length / history.length) * 100) + '%' : '0%';
});
</script>
