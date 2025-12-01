// Upload Handler
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('fileInput');
const previewContainer = document.getElementById('previewContainer');
const imagePreview = document.getElementById('imagePreview');
const processBtn = document.getElementById('processBtn');
const cancelBtn = document.getElementById('cancelBtn');

let currentFile = null;

// Click to upload
uploadArea.addEventListener('click', () => fileInput.click());

// Drag and drop
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.classList.add('dragover');
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.classList.remove('dragover');
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
    if (e.dataTransfer.files.length > 0) {
        handleFile(e.dataTransfer.files[0]);
    }
});

// File input change
fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        handleFile(e.target.files[0]);
    }
});

// Handle file
function handleFile(file) {
    if (!file.type.match('image.*')) {
        alert('Hanya file gambar yang diperbolehkan!');
        return;
    }
    
    if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran file maksimal 5MB!');
        return;
    }
    
    currentFile = file;
    const reader = new FileReader();
    reader.onload = (e) => {
        imagePreview.src = e.target.result;
        uploadArea.style.display = 'none';
        previewContainer.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

// Cancel
cancelBtn.addEventListener('click', () => {
    currentFile = null;
    fileInput.value = '';
    uploadArea.style.display = 'block';
    previewContainer.style.display = 'none';
});

// Process OCR
processBtn.addEventListener('click', async () => {
    if (!currentFile) return;
    
    showLoading('Memproses gambar...');
    
    const formData = new FormData();
    formData.append('image', currentFile);
    
    try {
        const response = await fetch('api/ocr.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        hideLoading();
        
        if (result.success) {
            displayResult(result.data);
            saveToHistory(result.data, true);
            
            // Log raw text untuk debugging
            if (result.raw_text) {
                console.log('=== RAW OCR TEXT ===');
                console.log(result.raw_text);
                console.log('===================');
            }
            if (result.debug) {
                console.log('Debug Info:', result.debug);
            }
        } else {
            alert('Error: ' + result.message);
            saveToHistory({}, false);
        }
    } catch (error) {
        hideLoading();
        alert('Terjadi kesalahan: ' + error.message);
        saveToHistory({}, false);
    }
});

// Display result
function displayResult(data) {
    document.getElementById('emptyState').style.display = 'none';
    document.getElementById('resultContainer').style.display = 'block';
    
    const fields = ['nik', 'nama', 'ttl', 'jk', 'alamat', 'rtrw', 'kelurahan', 'kecamatan', 'agama', 'status', 'pekerjaan', 'kewarganegaraan'];
    const mapping = {
        'jk': 'jenis_kelamin',
        'rtrw': 'rt_rw',
        'status': 'status_perkawinan'
    };
    
    fields.forEach(field => {
        const dataKey = mapping[field] || field;
        const value = data[dataKey] || '-';
        const element = document.getElementById('result-' + field);
        const item = document.getElementById('item-' + field);
        
        element.textContent = value;
        
        if (value && value !== '-') {
            item.classList.remove('empty');
            item.classList.add('filled');
        } else {
            item.classList.remove('filled');
            item.classList.add('empty');
        }
    });
    
    window.currentData = data;
}

// Export JSON
function exportJSON() {
    if (!window.currentData) return;
    
    const dataStr = JSON.stringify(window.currentData, null, 2);
    const blob = new Blob([dataStr], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'ktp_data_' + Date.now() + '.json';
    a.click();
}

// Copy to clipboard
function copyToClipboard() {
    if (!window.currentData) return;
    
    const text = Object.entries(window.currentData)
        .map(([key, value]) => `${key}: ${value}`)
        .join('\n');
    
    navigator.clipboard.writeText(text).then(() => {
        alert('Data berhasil dicopy!');
    });
}

// Toggle Edit Mode
let isEditMode = false;

function toggleEdit() {
    isEditMode = true;
    
    // Show edit inputs
    document.querySelectorAll('.result-item').forEach(item => {
        item.classList.add('editing');
    });
    
    // Copy values to edit inputs
    const fields = ['nik', 'nama', 'ttl', 'jk', 'alamat', 'rtrw', 'kelurahan', 'kecamatan', 'agama', 'status', 'pekerjaan', 'kewarganegaraan'];
    fields.forEach(field => {
        const value = document.getElementById('result-' + field).textContent;
        const input = document.getElementById('edit-' + field);
        if (input && value !== '-') {
            input.value = value;
        }
    });
    
    // Toggle buttons
    document.getElementById('editBtn').style.display = 'none';
    document.getElementById('saveBtn').style.display = 'inline-block';
    document.getElementById('cancelEditBtn').style.display = 'inline-block';
}

function saveEdit() {
    // Get edited values
    const fields = ['nik', 'nama', 'ttl', 'jk', 'alamat', 'rtrw', 'kelurahan', 'kecamatan', 'agama', 'status', 'pekerjaan', 'kewarganegaraan'];
    const mapping = {
        'jk': 'jenis_kelamin',
        'rtrw': 'rt_rw',
        'status': 'status_perkawinan'
    };
    
    const newData = {};
    fields.forEach(field => {
        const dataKey = mapping[field] || field;
        const value = document.getElementById('edit-' + field).value;
        newData[dataKey] = value;
    });
    
    // Update display
    window.currentData = newData;
    displayResult(newData);
    
    // Exit edit mode
    cancelEdit();
    
    alert('Data berhasil diupdate!');
}

function cancelEdit() {
    isEditMode = false;
    
    // Hide edit inputs
    document.querySelectorAll('.result-item').forEach(item => {
        item.classList.remove('editing');
    });
    
    // Toggle buttons
    document.getElementById('editBtn').style.display = 'inline-block';
    document.getElementById('saveBtn').style.display = 'none';
    document.getElementById('cancelEditBtn').style.display = 'none';
}

// Save to history
function saveToHistory(data, success) {
    const history = JSON.parse(localStorage.getItem('ktp_history') || '[]');
    history.unshift({
        date: new Date().toISOString(),
        data: data,
        success: success
    });
    localStorage.setItem('ktp_history', JSON.stringify(history.slice(0, 50)));
}

// Loading overlay
function showLoading(message) {
    const overlay = document.createElement('div');
    overlay.id = 'loadingOverlay';
    overlay.className = 'loading-overlay';
    overlay.innerHTML = `
        <div class="loading-content">
            <div class="spinner"></div>
            <h5>${message}</h5>
            <p class="text-muted">Mohon tunggu...</p>
        </div>
    `;
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.remove();
}
