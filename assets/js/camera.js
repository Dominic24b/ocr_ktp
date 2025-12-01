// Camera Handler
const video = document.getElementById('camera-preview');
const canvas = document.getElementById('canvas');
const startBtn = document.getElementById('startCameraBtn');
const stopBtn = document.getElementById('stopCameraBtn');
const captureBtn = document.getElementById('captureBtn');
const retakeBtn = document.getElementById('retakeBtn');
const processCaptureBtn = document.getElementById('processCaptureBtn');
const capturedContainer = document.getElementById('capturedContainer');
const capturedImage = document.getElementById('capturedImage');
const cameraContainer = document.getElementById('cameraContainer');

let stream = null;
let capturedBlob = null;

// Start camera
startBtn.addEventListener('click', async () => {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { 
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        });
        video.srcObject = stream;
        
        // Show video, hide placeholder
        const placeholder = document.getElementById('cameraPlaceholder');
        if (placeholder) placeholder.style.display = 'none';
        video.style.display = 'block';
        
        // Show/hide buttons
        startBtn.style.display = 'none';
        stopBtn.style.display = 'block';
        const captureSection = document.getElementById('captureSection');
        if (captureSection) {
            captureSection.style.display = 'block';
        }
    } catch (error) {
        alert('Tidak dapat mengakses kamera: ' + error.message);
    }
});

// Stop camera
stopBtn.addEventListener('click', () => {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        video.srcObject = null;
        
        // Hide video, show placeholder
        video.style.display = 'none';
        const placeholder = document.getElementById('cameraPlaceholder');
        if (placeholder) placeholder.style.display = 'flex';
        
        // Show/hide buttons
        startBtn.style.display = 'block';
        stopBtn.style.display = 'none';
        const captureSection = document.getElementById('captureSection');
        if (captureSection) {
            captureSection.style.display = 'none';
        }
    }
});

// Capture photo
captureBtn.addEventListener('click', () => {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0);
    
    canvas.toBlob((blob) => {
        capturedBlob = blob;
        capturedImage.src = URL.createObjectURL(blob);
        
        // Hide camera, show captured
        video.style.display = 'none';
        const captureSection = document.getElementById('captureSection');
        if (captureSection) {
            captureSection.style.display = 'none';
        }
        capturedContainer.style.display = 'block';
        
        stopBtn.click();
    }, 'image/jpeg', 0.95);
});

// Retake
retakeBtn.addEventListener('click', () => {
    capturedBlob = null;
    capturedContainer.style.display = 'none';
    startBtn.click();
});

// Process captured image
processCaptureBtn.addEventListener('click', async () => {
    if (!capturedBlob) return;
    
    showLoading('Memproses gambar...');
    
    const formData = new FormData();
    formData.append('image', capturedBlob, 'capture.jpg');
    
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
