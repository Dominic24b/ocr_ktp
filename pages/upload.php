<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-upload"></i> Upload Foto KTP</h5>
            </div>
            <div class="card-body">
                <div class="upload-area" id="uploadArea">
                    <i class="fas fa-cloud-upload-alt fa-4x text-muted mb-3"></i>
                    <h5>Klik atau Drag & Drop</h5>
                    <p class="text-muted">Format: JPG, PNG (Max 5MB)</p>
                    <input type="file" id="fileInput" accept="image/*" style="display: none;">
                </div>

                <div id="previewContainer" style="display: none;" class="mt-3">
                    <img id="imagePreview" class="img-fluid rounded" style="max-height: 400px;">
                    <div class="mt-3">
                        <button class="btn btn-primary" id="processBtn">
                            <i class="fas fa-cog"></i> Proses OCR
                        </button>
                        <button class="btn btn-secondary" id="cancelBtn">
                            <i class="fas fa-times"></i> Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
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
                    <p>Belum ada hasil. Upload foto KTP untuk memulai.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/upload.js"></script>
