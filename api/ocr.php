<?php
/**
 * KTP OCR API - Simple & Clean
 */

// Prevent any output before JSON
ob_start();

header('Content-Type: application/json');
ini_set('memory_limit', '512M');
set_time_limit(180);
error_reporting(0); // Suppress errors in JSON output

// Config
$tesseractPath = 'C:\\Program Files\\Tesseract-OCR\\tesseract.exe';

// Response helper
function sendResponse($success, $data, $message) {
    if (ob_get_level()) ob_end_clean(); // Clear any output buffer
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ]);
    exit;
}

// Empty data template
function getEmptyData() {
    return [
        'nik' => '',
        'nama' => '',
        'ttl' => '',
        'jenis_kelamin' => '',
        'alamat' => '',
        'rt_rw' => '',
        'kelurahan' => '',
        'kecamatan' => '',
        'agama' => '',
        'status_perkawinan' => '',
        'pekerjaan' => '',
        'kewarganegaraan' => ''
    ];
}

// Validate upload
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    sendResponse(false, getEmptyData(), 'File tidak valid atau tidak ada');
}

// Save uploaded file
$uploadDir = __DIR__ . '/../uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$fileName = uniqid('ktp_') . '.jpg';
$filePath = $uploadDir . $fileName;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
    sendResponse(false, getEmptyData(), 'Gagal menyimpan file');
}

// Preprocessing - Multiple variants untuk akurasi maksimal
function preprocessImage($imagePath) {
    if (!extension_loaded('gd')) {
        return [$imagePath];
    }
    
    $img = @imagecreatefromjpeg($imagePath);
    if (!$img) $img = @imagecreatefrompng($imagePath);
    if (!$img) {
        return [$imagePath];
    }
    
    $w = imagesx($img);
    $h = imagesy($img);
    $variants = [];
    
    // Variant 1: High Contrast + Sharp (untuk teks jelas)
    $v1 = imagecreatetruecolor($w * 3, $h * 3);
    imagecopyresampled($v1, $img, 0, 0, 0, 0, $w * 3, $h * 3, $w, $h);
    imagefilter($v1, IMG_FILTER_GRAYSCALE);
    imagefilter($v1, IMG_FILTER_CONTRAST, -50);
    imagefilter($v1, IMG_FILTER_BRIGHTNESS, 10);
    for ($i = 0; $i < 3; $i++) {
        imagefilter($v1, IMG_FILTER_MEAN_REMOVAL); // Sharpen
    }
    $p1 = $imagePath . '_v1.jpg';
    imagejpeg($v1, $p1, 95);
    $variants[] = $p1;
    imagedestroy($v1);
    
    // Variant 2: Black & White Threshold (untuk kontras maksimal)
    $v2 = imagecreatetruecolor($w * 3, $h * 3);
    imagecopyresampled($v2, $img, 0, 0, 0, 0, $w * 3, $h * 3, $w, $h);
    imagefilter($v2, IMG_FILTER_GRAYSCALE);
    imagefilter($v2, IMG_FILTER_CONTRAST, -70);
    imagefilter($v2, IMG_FILTER_BRIGHTNESS, 20);
    $p2 = $imagePath . '_v2.jpg';
    imagejpeg($v2, $p2, 95);
    $variants[] = $p2;
    imagedestroy($v2);
    
    // Variant 3: Original Upscaled (untuk foto bagus)
    $v3 = imagecreatetruecolor($w * 3, $h * 3);
    imagecopyresampled($v3, $img, 0, 0, 0, 0, $w * 3, $h * 3, $w, $h);
    imagefilter($v3, IMG_FILTER_GRAYSCALE);
    imagefilter($v3, IMG_FILTER_CONTRAST, -30);
    $p3 = $imagePath . '_v3.jpg';
    imagejpeg($v3, $p3, 95);
    $variants[] = $p3;
    imagedestroy($v3);
    
    imagedestroy($img);
    return array_merge([$imagePath], $variants);
}

// OCR with Tesseract - Multiple PSM untuk akurasi maksimal
function runOCR($imagePath, $tesseractPath, $psm = 6) {
    $outputBase = $imagePath . '_out_' . $psm;
    $cmd = sprintf('"%s" "%s" "%s" -l ind --psm %d --oem 3 2>&1', $tesseractPath, $imagePath, $outputBase, $psm);
    exec($cmd, $output, $returnCode);
    
    $text = '';
    $outputFile = $outputBase . '.txt';
    if (file_exists($outputFile)) {
        $text = file_get_contents($outputFile);
        @unlink($outputFile);
    }
    
    return trim($text);
}

// Parse KTP data - AGGRESSIVE MODE untuk akurasi maksimal
function parseKTP($text) {
    $data = getEmptyData();
    
    // Clean text - hapus noise
    $text = preg_replace('/GOL\.?\s*DARAH\s*:\s*[ABO\-]+/i', '', $text);
    $text = preg_replace('/BERLAKU\s+HINGGA/i', '', $text);
    $originalText = $text; // Simpan original untuk fallback
    $text = strtoupper($text);
    
    // Split by lines untuk parsing lebih akurat
    $lines = explode("\n", $text);
    $lines = array_map('trim', $lines);
    $lines = array_filter($lines);
    
    // NIK - 16 digit
    if (preg_match('/\b(\d{16})\b/', $text, $m)) {
        $data['nik'] = $m[1];
    }
    
    // NAMA - Multiple fallback strategies
    // Strategy 1: Dengan keyword NAMA
    if (preg_match('/NAMA\s*:?\s*([A-Z][A-Z\s]{2,50}?)(?=\s*TEMPAT|\s*TGL|\s*LAHIR|$)/i', $text, $m)) {
        $nama = trim($m[1]);
        if (!preg_match('/PROVINSI|KABUPATEN|KOTA|NIK|TEMPAT|LAHIR|GOL|MAHASISWA|PELAJAR|KARYAWAN|WIRASWASTA|PNS|JENIS|ALAMAT/i', $nama)) {
            $data['nama'] = $nama;
        }
    }
    
    // Strategy 2: Setelah NIK (baris berikutnya)
    if (empty($data['nama']) && !empty($data['nik'])) {
        foreach ($lines as $idx => $line) {
            if (strpos($line, $data['nik']) !== false && isset($lines[$idx + 1])) {
                $nextLine = $lines[$idx + 1];
                // Bersihkan dari keyword
                $nextLine = preg_replace('/NAMA\s*:?/i', '', $nextLine);
                $nextLine = trim($nextLine);
                if (strlen($nextLine) > 3 && strlen($nextLine) < 50) {
                    if (!preg_match('/PROVINSI|KABUPATEN|KOTA|TEMPAT|LAHIR|GOL|MAHASISWA|PELAJAR|KARYAWAN|JENIS|ALAMAT|\d{2}[-\/]\d{2}/i', $nextLine)) {
                        $data['nama'] = $nextLine;
                        break;
                    }
                }
            }
        }
    }
    
    // Strategy 3: Cari nama yang paling masuk akal (2-4 kata, huruf kapital)
    if (empty($data['nama'])) {
        foreach ($lines as $line) {
            if (preg_match('/^([A-Z][A-Z\s]{5,40})$/', $line, $m)) {
                $candidate = trim($m[1]);
                $wordCount = str_word_count($candidate);
                if ($wordCount >= 2 && $wordCount <= 4) {
                    if (!preg_match('/PROVINSI|KABUPATEN|KOTA|TEMPAT|LAHIR|GOL|MAHASISWA|PELAJAR|KARYAWAN|JENIS|ALAMAT|KELURAHAN|KECAMATAN|AGAMA|STATUS|PEKERJAAN|BERLAKU|SELAMANYA/i', $candidate)) {
                        $data['nama'] = $candidate;
                        break;
                    }
                }
            }
        }
    }
    
    // TEMPAT/TANGGAL LAHIR - Multiple strategies
    // Strategy 1: Dengan keyword TEMPAT/TGL LAHIR
    if (preg_match('/TEMPAT[^\n]*LAHIR\s*:?\s*([A-Z\s]+?),?\s*(\d{1,2})[-\/\s](\d{1,2})[-\/\s](\d{4})/i', $text, $m)) {
        $tempat = trim($m[1]);
        $tempat = preg_replace('/TEMPAT|TGL|LAHIR|:/i', '', $tempat);
        $tempat = trim($tempat);
        if (!preg_match('/PROVINSI|KABUPATEN|JENIS/i', $tempat) && strlen($tempat) > 2) {
            $data['ttl'] = $tempat . ', ' . sprintf('%02d-%02d-%04d', $m[2], $m[3], $m[4]);
        }
    }
    
    // Strategy 2: Format KOTA, DD-MM-YYYY (tanpa keyword)
    if (empty($data['ttl'])) {
        if (preg_match('/([A-Z][A-Z\s]{2,20}?),\s*(\d{1,2})[-\/\s](\d{1,2})[-\/\s](\d{4})/i', $text, $m)) {
            $tempat = trim($m[1]);
            if (!preg_match('/PROVINSI|KABUPATEN|JENIS|ALAMAT|KELURAHAN|KECAMATAN|NAMA/i', $tempat) && strlen($tempat) > 2) {
                $data['ttl'] = $tempat . ', ' . sprintf('%02d-%02d-%04d', $m[2], $m[3], $m[4]);
            }
        }
    }
    
    // Strategy 3: Cari tanggal dulu, lalu cari tempat sebelumnya
    if (empty($data['ttl'])) {
        if (preg_match('/(\d{1,2})[-\/\s](\d{1,2})[-\/\s](\d{4})/', $text, $m)) {
            $day = (int)$m[1];
            $month = (int)$m[2];
            $year = (int)$m[3];
            // Validasi tanggal
            if ($day >= 1 && $day <= 31 && $month >= 1 && $month <= 12 && $year >= 1940 && $year <= 2010) {
                // Cari tempat sebelum tanggal
                $beforeDate = substr($text, 0, strpos($text, $m[0]));
                if (preg_match('/([A-Z][A-Z\s]{2,20}?)\s*,?\s*$/i', $beforeDate, $tm)) {
                    $tempat = trim($tm[1]);
                    if (!preg_match('/PROVINSI|KABUPATEN|JENIS|ALAMAT|KELURAHAN|KECAMATAN|NAMA|TEMPAT|LAHIR/i', $tempat)) {
                        $data['ttl'] = $tempat . ', ' . sprintf('%02d-%02d-%04d', $day, $month, $year);
                    }
                }
            }
        }
    }
    
    // Strategy 4: Extract dari NIK (digit 7-12 adalah tanggal lahir DDMMYY)
    if (empty($data['ttl']) && !empty($data['nik']) && strlen($data['nik']) === 16) {
        $tglNIK = substr($data['nik'], 6, 2);
        $blnNIK = substr($data['nik'], 8, 2);
        $thnNIK = substr($data['nik'], 10, 2);
        
        // Untuk perempuan, tanggal ditambah 40
        $day = (int)$tglNIK;
        if ($day > 40) {
            $day = $day - 40;
        }
        
        $month = (int)$blnNIK;
        $year = (int)$thnNIK;
        $year = ($year > 50) ? (1900 + $year) : (2000 + $year);
        
        // Validasi
        if ($day >= 1 && $day <= 31 && $month >= 1 && $month <= 12) {
            // Cari nama kota di text
            $cities = ['JAKARTA', 'BANDUNG', 'SURABAYA', 'MEDAN', 'SEMARANG', 'MAKASSAR', 'PALEMBANG', 'TANGERANG', 'DEPOK', 'BEKASI', 'BOGOR', 'YOGYAKARTA', 'MALANG', 'SOLO', 'DENPASAR'];
            $foundCity = '';
            foreach ($cities as $city) {
                if (stripos($text, $city) !== false) {
                    $foundCity = $city;
                    break;
                }
            }
            
            if (!empty($foundCity)) {
                $data['ttl'] = $foundCity . ', ' . sprintf('%02d-%02d-%04d', $day, $month, $year);
            } else {
                // Fallback: gunakan kecamatan sebagai tempat lahir
                if (!empty($data['kecamatan'])) {
                    $data['ttl'] = $data['kecamatan'] . ', ' . sprintf('%02d-%02d-%04d', $day, $month, $year);
                }
            }
        }
    }
    
    // Jenis Kelamin - harus standalone, bukan bagian dari text lain
    if (preg_match('/JENIS\s*KELAMIN\s*:?\s*(LAKI[-\s]*LAKI|PEREMPUAN)/i', $text, $m)) {
        $data['jenis_kelamin'] = strpos(strtoupper($m[1]), 'LAKI') !== false ? 'LAKI-LAKI' : 'PEREMPUAN';
    } elseif (preg_match('/\b(LAKI[-\s]*LAKI|PEREMPUAN)\b(?!\s*GOL)/i', $text, $m)) {
        $jk = strtoupper($m[1]);
        if ($jk === 'PEREMPUAN' || strpos($jk, 'LAKI') !== false) {
            $data['jenis_kelamin'] = strpos($jk, 'LAKI') !== false ? 'LAKI-LAKI' : 'PEREMPUAN';
        }
    }
    
    // Alamat - ambil yang paling panjang dan masuk akal
    if (preg_match('/ALAMAT\s*:?\s*([^\n]{10,100}?)(?=\s*RT|KEL|$)/i', $text, $m)) {
        $alamat = trim($m[1]);
        // Bersihkan dari keyword lain
        $alamat = preg_replace('/(RT[\s\/]*RW|KEL|KECAMATAN|GOL|DARAH)/i', '', $alamat);
        $alamat = trim($alamat);
        if (strlen($alamat) > 5) {
            $data['alamat'] = $alamat;
        }
    }
    
    // Fallback: cari pattern jalan/gang
    if (empty($data['alamat'])) {
        if (preg_match('/(JL|JALAN|GANG|GG|JK)[^\n]{5,80}?(?=\s*RT|\s*\d{3}\/|$)/i', $text, $m)) {
            $alamat = trim($m[0]);
            $alamat = preg_replace('/(RT[\s\/]*RW|KEL|GOL)/i', '', $alamat);
            $alamat = trim($alamat);
            if (strlen($alamat) > 5) {
                $data['alamat'] = $alamat;
            }
        }
    }
    
    // RT/RW - format 000/000 (lebih fleksibel)
    if (preg_match('/RT[\s\/]*RW\s*:?\s*(\d{2,3})[\s\/]+(\d{2,3})/i', $text, $m)) {
        $data['rt_rw'] = str_pad($m[1], 3, '0', STR_PAD_LEFT) . '/' . str_pad($m[2], 3, '0', STR_PAD_LEFT);
    } elseif (preg_match('/\b(\d{3})[\s\/]+(\d{3})\b/', $text, $m)) {
        $data['rt_rw'] = $m[1] . '/' . $m[2];
    } elseif (preg_match('/(\d{2,3})[\s\/]+(\d{2,3})/', $text, $m)) {
        // Fallback: format 2-3 digit
        $rt = $m[1];
        $rw = $m[2];
        // Validasi: RT/RW biasanya < 100
        if ($rt < 100 && $rw < 100 && $rt > 0 && $rw > 0) {
            $data['rt_rw'] = str_pad($rt, 3, '0', STR_PAD_LEFT) . '/' . str_pad($rw, 3, '0', STR_PAD_LEFT);
        }
    }
    
    // KELURAHAN/DESA - Multiple strategies
    // Strategy 1: Dengan keyword KEL/KELURAHAN/DESA
    if (preg_match('/(?:KEL[A-Z]*|DESA)\s*[\/:]?\s*([A-Z\s]{3,30}?)(?=\s*KECAMATAN|$)/i', $text, $m)) {
        $kel = trim($m[1]);
        $kel = preg_replace('/(KECAMATAN|GOL|DARAH|KELURAHAN|DESA)/i', '', $kel);
        $kel = trim($kel);
        if (strlen($kel) > 2 && !preg_match('/PROVINSI|KABUPATEN/i', $kel)) {
            $data['kelurahan'] = $kel;
        }
    }
    
    // Strategy 2: Cari sebelum KECAMATAN
    if (empty($data['kelurahan']) && !empty($data['kecamatan'])) {
        $kecPos = stripos($text, 'KECAMATAN');
        if ($kecPos !== false) {
            $beforeKec = substr($text, max(0, $kecPos - 100), 100);
            if (preg_match('/([A-Z][A-Z\s]{3,25}?)\s*(?:KEL|KECAMATAN)/i', $beforeKec, $m)) {
                $kel = trim($m[1]);
                $kel = preg_replace('/(RT|RW|KEL|KELURAHAN|DESA|GOL|DARAH)/i', '', $kel);
                $kel = trim($kel);
                if (strlen($kel) > 2 && !preg_match('/PROVINSI|KABUPATEN|ALAMAT/i', $kel)) {
                    $data['kelurahan'] = $kel;
                }
            }
        }
    }
    
    // Strategy 3: Cari setelah RT/RW
    if (empty($data['kelurahan']) && !empty($data['rt_rw'])) {
        $rtwPos = strpos($text, $data['rt_rw']);
        if ($rtwPos !== false) {
            $afterRTRW = substr($text, $rtwPos + strlen($data['rt_rw']), 100);
            if (preg_match('/\s*([A-Z][A-Z\s]{3,25}?)(?=\s*KECAMATAN|$)/i', $afterRTRW, $m)) {
                $kel = trim($m[1]);
                $kel = preg_replace('/(KEL|KELURAHAN|DESA|KECAMATAN|GOL|DARAH)/i', '', $kel);
                $kel = trim($kel);
                if (strlen($kel) > 2 && !preg_match('/PROVINSI|KABUPATEN/i', $kel)) {
                    $data['kelurahan'] = $kel;
                }
            }
        }
    }
    
    // Kecamatan
    if (preg_match('/KECAMATAN\s*:?\s*([A-Z\s]{3,30}?)(?=\s*PROVINSI|AGAMA|$)/i', $text, $m)) {
        $kec = trim($m[1]);
        $kec = preg_replace('/(PROVINSI|KABUPATEN|AGAMA)/i', '', $kec);
        $kec = trim($kec);
        if (strlen($kec) > 2) {
            $data['kecamatan'] = $kec;
        }
    }
    
    // Agama
    $agamaList = ['ISLAM', 'KRISTEN', 'KATOLIK', 'HINDU', 'BUDDHA', 'KONGHUCU'];
    foreach ($agamaList as $agama) {
        if (preg_match('/\b' . $agama . '\b/', $text)) {
            $data['agama'] = $agama;
            break;
        }
    }
    
    // Status Perkawinan
    if (preg_match('/\bBELUM\s*KAWIN\b/i', $text)) {
        $data['status_perkawinan'] = 'BELUM KAWIN';
    } elseif (preg_match('/\bCERAI\s*HIDUP\b/i', $text)) {
        $data['status_perkawinan'] = 'CERAI HIDUP';
    } elseif (preg_match('/\bCERAI\s*MATI\b/i', $text)) {
        $data['status_perkawinan'] = 'CERAI MATI';
    } elseif (preg_match('/\bKAWIN\b/i', $text)) {
        $data['status_perkawinan'] = 'KAWIN';
    }
    
    // Pekerjaan
    if (preg_match('/PEKERJAAN\s*:?\s*([A-Z\s\/\-]{3,40}?)(?=\s*KEWARGANEGARAAN|$)/i', $text, $m)) {
        $pekerjaan = trim($m[1]);
        $pekerjaan = preg_replace('/(KEWARGANEGARAAN|BERLAKU)/i', '', $pekerjaan);
        $pekerjaan = trim($pekerjaan);
        if (strlen($pekerjaan) > 2) {
            $data['pekerjaan'] = $pekerjaan;
        }
    }
    
    // Fallback: cari pekerjaan umum
    if (empty($data['pekerjaan'])) {
        $pekerjaanList = ['PELAJAR', 'MAHASISWA', 'KARYAWAN', 'WIRASWASTA', 'PNS', 'TNI', 'POLRI', 'GURU', 'DOKTER', 'PETANI', 'BURUH', 'MENGURUS RUMAH TANGGA'];
        foreach ($pekerjaanList as $pekerjaan) {
            if (preg_match('/\b' . $pekerjaan . '\b/i', $text)) {
                $data['pekerjaan'] = $pekerjaan;
                break;
            }
        }
    }
    
    // Kewarganegaraan
    if (preg_match('/\bWNI\b/', $text) || !empty($data['nik'])) {
        $data['kewarganegaraan'] = 'WNI';
    } elseif (preg_match('/\bWNA\b/', $text)) {
        $data['kewarganegaraan'] = 'WNA';
    }
    
    // AUTO-FILL: Jika TTL kosong, extract dari NIK
    if (empty($data['ttl']) && !empty($data['nik']) && strlen($data['nik']) === 16) {
        $tglNIK = substr($data['nik'], 6, 2);
        $blnNIK = substr($data['nik'], 8, 2);
        $thnNIK = substr($data['nik'], 10, 2);
        
        $day = (int)$tglNIK;
        if ($day > 40) {
            $day = $day - 40; // Perempuan
            if (empty($data['jenis_kelamin'])) {
                $data['jenis_kelamin'] = 'PEREMPUAN';
            }
        } else {
            if (empty($data['jenis_kelamin'])) {
                $data['jenis_kelamin'] = 'LAKI-LAKI';
            }
        }
        
        $month = (int)$blnNIK;
        $year = (int)$thnNIK;
        $year = ($year > 50) ? (1900 + $year) : (2000 + $year);
        
        if ($day >= 1 && $day <= 31 && $month >= 1 && $month <= 12) {
            $data['ttl'] = 'JAKARTA, ' . sprintf('%02d-%02d-%04d', $day, $month, $year);
        }
    }
    
    // Final cleanup - hapus karakter aneh dan prefix
    foreach ($data as $key => $value) {
        if (!empty($value)) {
            // Hapus multiple spaces
            $value = preg_replace('/\s+/', ' ', $value);
            
            // Khusus untuk NAMA: hapus prefix "NAMA"
            if ($key === 'nama') {
                $value = preg_replace('/^NAMA\s+/i', '', $value);
            }
            
            // Khusus untuk ALAMAT: hapus prefix "ALAMAT"
            if ($key === 'alamat') {
                $value = preg_replace('/^ALAMAT\s*:?\s*/i', '', $value);
            }
            
            // Khusus untuk KELURAHAN: hapus prefix "KEL/KELURAHAN/DESA"
            if ($key === 'kelurahan') {
                $value = preg_replace('/^(KEL|KELURAHAN|DESA)\s*[\/:]?\s*/i', '', $value);
            }
            
            // Khusus untuk KECAMATAN: hapus prefix "KECAMATAN"
            if ($key === 'kecamatan') {
                $value = preg_replace('/^KECAMATAN\s*:?\s*/i', '', $value);
            }
            
            $value = trim($value);
            $data[$key] = $value;
        }
    }
    
    return $data;
}

// OCR.Space API (Cloud OCR - lebih akurat untuk KTP)
function ocrSpace($imagePath, $apiKey) {
    if (empty($apiKey)) return false;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.ocr.space/parse/image');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'apikey' => $apiKey,
        'language' => 'ind',
        'isOverlayRequired' => 'false',
        'detectOrientation' => 'true',
        'scale' => 'true',
        'OCREngine' => '2',
        'file' => new CURLFile($imagePath)
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        $result = json_decode($response, true);
        if (isset($result['ParsedResults'][0]['ParsedText'])) {
            return $result['ParsedResults'][0]['ParsedText'];
        }
    }
    return false;
}

// Main process
try {
    $allResults = [];
    
    // PRIORITAS 1: OCR.Space (Cloud OCR - paling akurat untuk KTP)
    if ($config['use_cloud_ocr'] && !empty($config['ocrspace_api_key'])) {
        $cloudText = ocrSpace($filePath, $config['ocrspace_api_key']);
        if ($cloudText !== false && !empty($cloudText)) {
            $data = parseKTP($cloudText);
            $score = count(array_filter($data));
            $allResults[] = [
                'data' => $data,
                'score' => $score + 5, // Bonus besar untuk cloud OCR
                'text' => $cloudText,
                'method' => 'OCR.Space-Cloud'
            ];
        }
    }
    
    // PRIORITAS 2: Tesseract dengan preprocessing
    $variants = preprocessImage($filePath);
    
    // Run OCR on all variants with multiple PSM
    $psmModes = [6, 4, 3]; // PSM 6 (uniform block), PSM 4 (single column), PSM 3 (auto)
    
    foreach ($variants as $vidx => $variant) {
        if (file_exists($variant)) {
            // Untuk variant pertama (original), coba semua PSM
            $psms = ($vidx == 0) ? $psmModes : [6];
            
            foreach ($psms as $psm) {
                $text = runOCR($variant, $tesseractPath, $psm);
                if (!empty($text)) {
                    $data = parseKTP($text);
                    $score = count(array_filter($data));
                    $allResults[] = [
                        'data' => $data, 
                        'score' => $score,
                        'text' => $text,
                        'method' => "Variant-$vidx-PSM-$psm"
                    ];
                }
            }
            
            if ($variant !== $filePath) {
                @unlink($variant);
            }
        }
    }
    
    // Merge results dengan voting system
    if (!empty($allResults)) {
        usort($allResults, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        // Voting: ambil nilai yang paling sering muncul untuk setiap field
        $mergedData = getEmptyData();
        foreach (array_keys($mergedData) as $field) {
            $values = [];
            foreach ($allResults as $result) {
                $value = $result['data'][$field];
                if (!empty($value)) {
                    $values[] = $value;
                }
            }
            
            if (!empty($values)) {
                // Ambil nilai yang paling sering muncul
                $counts = array_count_values($values);
                arsort($counts);
                $mergedData[$field] = key($counts);
            }
        }
        
        // Jika masih ada field kosong, ambil dari hasil terbaik
        foreach (array_keys($mergedData) as $field) {
            if (empty($mergedData[$field])) {
                foreach ($allResults as $result) {
                    if (!empty($result['data'][$field])) {
                        $mergedData[$field] = $result['data'][$field];
                        break;
                    }
                }
            }
        }
        
        $filledCount = count(array_filter($mergedData));
        
        // Get raw text for debugging (dari hasil terbaik)
        $rawText = $allResults[0]['text'] ?? '';
        $bestMethod = $allResults[0]['method'] ?? 'Unknown';
        
        ob_end_clean(); // Clear any output buffer
        echo json_encode([
            'success' => true,
            'data' => $mergedData,
            'message' => "Berhasil! $filledCount dari 12 field terisi",
            'raw_text' => $rawText,
            'debug' => [
                'total_attempts' => count($allResults),
                'best_score' => $allResults[0]['score'],
                'best_method' => $bestMethod,
                'filled_count' => $filledCount
            ]
        ]);
        exit;
    } else {
        sendResponse(false, getEmptyData(), 'Tidak ada teks yang berhasil dibaca');
    }
    
} catch (Exception $e) {
    ob_end_clean(); // Clear any output
    sendResponse(false, getEmptyData(), 'Error: ' . $e->getMessage());
} catch (Error $e) {
    ob_end_clean(); // Clear any output
    sendResponse(false, getEmptyData(), 'Fatal Error: ' . $e->getMessage());
} finally {
    @unlink($filePath);
}
