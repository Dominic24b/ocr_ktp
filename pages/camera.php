<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-camera"></i> Kamera</h5>
            </div>
            <div class="card-body">
                <!-- Camera Preview -->
                <div class="camera-box">
                    <video id="camera-preview" autoplay playsinline></video>
                    <div class="camera-placeholder" id="cameraPlaceholder">
                        <div class="text-center">
                            <i class="fas fa-video fa-3x mb-3"></i>
                            <p class="mb-0">Kamera belum aktif</p>
                            <small class="text-muted">Klik tombol di bawah untuk mengaktifkan</small>
                        </div>
                    </div>
                </div>

                <canvas id="canvas"></canvas>

                <!-- Capture Button -->
                <div id="captureSection" class="capture-section">
                    <button class="btn btn-primary w-100" id="captureBtn">
                        <i class="fas fa-camera"></i> Ambil Foto
                    </button>
                </div>

                <!-- Captured Image -->
                <div id="capturedContainer" class="captured-section">
                    <img id="capturedImage" class="captured-image">
                    <div class="d-grid gap-2 mt-3">
                        <button class="btn btn-primary btn-lg" id="processCaptureBtn">
                            <i class="fas fa-cog"></i> Proses OCR
                        </button>
                        <button class="btn btn-secondary" id="retakeBtn">
                            <i class="fas fa-redo"></i> Ambil Ulang
                        </button>
                    </div>
                </div>

                <!-- Camera Controls -->
                <div class="camera-controls">
                    <button class="btn btn-success w-100" id="startCameraBtn">
                        <i class="fas fa-video"></i> Aktifkan Kamera
                    </button>
                    <button class="btn btn-danger w-100" id="stopCameraBtn">
                        <i class="fas fa-stop"></i> Matikan Kamera
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> Hasil OCR</h5>
            </div>
            <div class="card-body">
                <div id="resultContainer" style="display: none;">
                    <div class="result-item" id="item-nik">
                        <div class="result-label">NIK</div>
                        <div class="result-value" id="result-nik">-</div>
                        <input type="text" class="edit-input" id="edit-nik" maxlength="16">
                    </div>
                    <div class="result-item" id="item-nama">
                        <div class="result-label">Nama</div>
                        <div class="result-value" id="result-nama">-</div>
                        <input type="text" class="edit-input" id="edit-nama">
                    </div>
                    <div class="result-item" id="item-ttl">
                        <div class="result-label">Tempat/Tanggal Lahir</div>
                        <div class="result-value" id="result-ttl">-</div>
                        <input type="text" class="edit-input" id="edit-ttl" placeholder="JAKARTA, 01-01-1990">
                    </div>
                    <div class="result-item" id="item-jk">
                        <div class="result-label">Jenis Kelamin</div>
                        <div class="result-value" id="result-jk">-</div>
                        <select class="edit-input" id="edit-jk">
                            <option value="">Pilih...</option>
                            <option value="LAKI-LAKI">LAKI-LAKI</option>
                            <option value="PEREMPUAN">PEREMPUAN</option>
                        </select>
                    </div>
                    <div class="result-item" id="item-alamat">
                        <div class="result-label">Alamat</div>
                        <div class="result-value" id="result-alamat">-</div>
                        <input type="text" class="edit-input" id="edit-alamat">
                    </div>
                    <div class="result-item" id="item-rtrw">
                        <div class="result-label">RT/RW</div>
                        <div class="result-value" id="result-rtrw">-</div>
                        <input type="text" class="edit-input" id="edit-rtrw" placeholder="001/002">
                    </div>
                    <div class="result-item" id="item-kelurahan">
                        <div class="result-label">Kelurahan/Desa</div>
                        <div class="result-value" id="result-kelurahan">-</div>
                        <input type="text" class="edit-input" id="edit-kelurahan">
                    </div>
                    <div class="result-item" id="item-kecamatan">
                        <div class="result-label">Kecamatan</div>
                        <div class="result-value" id="result-kecamatan">-</div>
                        <input type="text" class="edit-input" id="edit-kecamatan">
                    </div>
                    <div class="result-item" id="item-agama">
                        <div class="result-label">Agama</div>
                        <div class="result-value" id="result-agama">-</div>
                        <select class="edit-input" id="edit-agama">
                            <option value="">Pilih...</option>
                            <option value="ISLAM">ISLAM</option>
                            <option value="KRISTEN">KRISTEN</option>
                            <option value="KATOLIK">KATOLIK</option>
                            <option value="HINDU">HINDU</option>
                            <option value="BUDDHA">BUDDHA</option>
                            <option value="KONGHUCU">KONGHUCU</option>
                        </select>
                    </div>
                    <div class="result-item" id="item-status">
                        <div class="result-label">Status Perkawinan</div>
                        <div class="result-value" id="result-status">-</div>
                        <select class="edit-input" id="edit-status">
                            <option value="">Pilih...</option>
                            <option value="BELUM KAWIN">BELUM KAWIN</option>
                            <option value="KAWIN">KAWIN</option>
                            <option value="CERAI HIDUP">CERAI HIDUP</option>
                            <option value="CERAI MATI">CERAI MATI</option>
                        </select>
                    </div>
                    <div class="result-item" id="item-pekerjaan">
                        <div class="result-label">Pekerjaan</div>
                        <div class="result-value" id="result-pekerjaan">-</div>
                        <input type="text" class="edit-input" id="edit-pekerjaan">
                    </div>
                    <div class="result-item" id="item-kewarganegaraan">
                        <div class="result-label">Kewarganegaraan</div>
                        <div class="result-value" id="result-kewarganegaraan">-</div>
                        <select class="edit-input" id="edit-kewarganegaraan">
                            <option value="">Pilih...</option>
                            <option value="WNI">WNI</option>
                            <option value="WNA">WNA</option>
                        </select>
                    </div>

                    <div class="edit-actions">
                        <div class="action-buttons">
                            <button class="btn btn-warning" id="editBtn" onclick="toggleEdit()">
                                <i class="fas fa-edit"></i> Edit Data
                            </button>
                            <button class="btn btn-primary" id="saveBtn" style="display: none;" onclick="saveEdit()">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <button class="btn btn-secondary" id="cancelEditBtn" style="display: none;" onclick="cancelEdit()">
                                <i class="fas fa-times"></i> Batal
                            </button>
                            <button class="btn btn-success" onclick="exportJSON()">
                                <i class="fas fa-download"></i> Export JSON
                            </button>
                            <button class="btn btn-info" onclick="copyToClipboard()">
                                <i class="fas fa-copy"></i> Copy Data
                            </button>
                        </div>
                    </div>
                </div>

                <div id="emptyState" class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-4x mb-3"></i>
                    <p>Belum ada hasil. Ambil foto KTP untuk memulai.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/camera.js"></script>
