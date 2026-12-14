// Mengambil elemen halaman

const video = document.getElementById('video');
const canvas = document.getElementById('canvas');

const context = canvas.getContext('2d', {
    willReadFrequently: true
});

const startButton = document.getElementById('startCamera');
const stopButton = document.getElementById('stopCamera');

const fileInput = document.getElementById('qrFile');
const statusBox = document.getElementById('status');
const resultBox = document.getElementById('result');

const placeholder = document.getElementById('cameraPlaceholder');

const csrfToken = document.querySelector(
    'meta[name="csrf-token"]'
).content;

let stream = null;
let scanning = false;
let processing = false;
let scanTimer = null;


// Jam digital WITA

function updateClock() {

    const waktu = new Date().toLocaleTimeString('id-ID', {
        timeZone: 'Asia/Makassar',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });

    document.getElementById('clock').textContent =
        waktu.replace(/\./g, ':');
}

updateClock();

setInterval(updateClock, 1000);


// Menampilkan status

function showStatus(message, type = '') {

    statusBox.textContent = message;

    statusBox.className = 'status ' + type;
}


// Mematikan kamera

function stopCamera() {

    scanning = false;

    clearTimeout(scanTimer);

    if (stream) {

        stream.getTracks().forEach(track => {
            track.stop();
        });

        stream = null;
    }

    video.srcObject = null;

    video.hidden = true;
    placeholder.hidden = false;

    startButton.disabled = processing;
    stopButton.disabled = true;
}


// Mengirim token QR ke Laravel

async function verifyQR(token) {

    if (processing) return;

    processing = true;

    stopCamera();

    fileInput.disabled = true;
    resultBox.hidden = true;

    showStatus('Memeriksa identitas siswa...');

    try {

        const response = await fetch(
            '/operator/absensi',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify({
                    token: token,

                    reason: document.getElementById('reason')
                        .value.trim(),
                    direction: document.querySelector(
                        'input[name="direction"]:checked'
                    ).value
                })
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {

            showStatus(
                data.message || 'QR Code tidak valid.',
                'error'
            );

            return;
        }

        document.getElementById('studentName')
            .textContent = data.siswa.nama;

        document.getElementById('studentNis')
            .textContent = data.siswa.nis;

        document.getElementById('studentClass')
            .textContent = data.siswa.kelas;

        document.getElementById('scanTime')
            .textContent = data.waktu + ' WITA';

        document.getElementById('attendanceStatus')
            .textContent = data.status;

        document.getElementById('lateMinutes')
            .textContent = data.direction === 'Masuk'
                ? data.terlambat + ' menit'
                : '-';

        // Menampilkan keterlambatan kembali

        if (data.direction === 'Kembali ke sekolah') {

            document.getElementById('lateMinutes')
                .textContent = data.terlambat + ' menit';

        }

        // Menampilkan alasan izin

        const reasonRow = document.getElementById('reasonRow');

        const deadlineRow = document.getElementById('deadlineRow');

        reasonRow.hidden = !data.alasan;

        deadlineRow.hidden = !data.batas_kembali;

        document.getElementById('permitReason')
            .textContent = data.alasan || '-';

        document.getElementById('permitDeadline')
            .textContent = data.batas_kembali
                ? data.batas_kembali + ' WITA'
                : '-';

        // Mengosongkan alasan setelah berhasil disimpan

        if (data.direction === 'Izin keluar') {

            document.getElementById('reason').value = '';

        }

        resultBox.hidden = false;

        showStatus(
            data.message + ' ' + data.status,
            'success'
        );

    } catch (error) {

        showStatus(
            'Gagal menghubungi server. Periksa koneksi dan sesi login.',
            'error'
        );

    } finally {

        processing = false;

        startButton.disabled = false;
        fileInput.disabled = false;
        fileInput.value = '';
    }
}


// Membaca gambar melalui canvas

function readQR(source, width, height) {

    const scale = Math.min(
        1,
        1600 / Math.max(width, height)
    );

    canvas.width = Math.max(1, Math.round(width * scale));
    canvas.height = Math.max(1, Math.round(height * scale));

    context.drawImage(
        source,
        0,
        0,
        canvas.width,
        canvas.height
    );

    const imageData = context.getImageData(
        0,
        0,
        canvas.width,
        canvas.height
    );

    return jsQR(
        imageData.data,
        imageData.width,
        imageData.height
    );
}


// Membaca QR melalui kamera

function scanCamera() {

    if (!scanning || processing) return;

    if (video.readyState >= 2) {

        const code = readQR(
            video,
            video.videoWidth,
            video.videoHeight
        );

        if (code) {

            verifyQR(code.data);

            return;
        }
    }

    scanTimer = setTimeout(scanCamera, 200);
}


// Mengaktifkan kamera

startButton.addEventListener('click', async function () {

    if (processing || scanning) return;

    resultBox.hidden = true;
    startButton.disabled = true;
    fileInput.disabled = true;

    try {

        if (typeof jsQR !== 'function') {
            throw new Error('Library QR belum tersedia.');
        }

        stream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: {
                    ideal: 'environment'
                }
            },
            audio: false
        });

        video.srcObject = stream;

        video.hidden = false;
        placeholder.hidden = true;

        await video.play();

        scanning = true;

        stopButton.disabled = false;

        showStatus('Kamera aktif. Arahkan QR Code siswa.');

        scanCamera();

    } catch (error) {

        stopCamera();

        fileInput.disabled = false;

        showStatus(
            'Kamera gagal dibuka. Periksa izin kamera dan library QR.',
            'error'
        );
    }
});


// Tombol matikan kamera

stopButton.addEventListener('click', function () {

    stopCamera();

    fileInput.disabled = false;

    showStatus('Kamera dimatikan.');
});


// Membaca QR melalui upload gambar

fileInput.addEventListener('change', async function () {

    const file = this.files[0];

    if (!file || processing) return;

    resultBox.hidden = true;

    if (!['image/png', 'image/jpeg'].includes(file.type)) {

        showStatus('Gunakan gambar PNG atau JPG.', 'error');

        this.value = '';

        return;
    }

    if (file.size > 5 * 1024 * 1024) {

        showStatus('Ukuran gambar maksimal 5 MB.', 'error');

        this.value = '';

        return;
    }

    stopCamera();

    startButton.disabled = true;
    fileInput.disabled = true;

    showStatus('Membaca QR Code...');

    let image = null;

    try {

        image = await createImageBitmap(file);

        const code = readQR(
            image,
            image.width,
            image.height
        );

        if (code) {

            await verifyQR(code.data);

        } else {

            showStatus(
                'QR Code tidak ditemukan pada gambar.',
                'error'
            );
        }

    } catch (error) {

        showStatus('Gambar gagal diproses.', 'error');

    } finally {

        if (image) image.close();

        fileInput.value = '';
        fileInput.disabled = false;
        startButton.disabled = false;
    }
});


// Memastikan kamera berhenti saat keluar halaman

window.addEventListener('pagehide', stopCamera);
// Pengaturan mode izin keluar

const permitFields = document.getElementById('permitFields');

const reasonInput = document.getElementById('reason');

const modeInputs = document.querySelectorAll(
    'input[name="direction"]'
);

function updatePermitFields() {

    const mode = document.querySelector(
        'input[name="direction"]:checked'
    ).value;

    permitFields.hidden = mode !== 'Izin keluar';

    if (mode !== 'Izin keluar') {
        reasonInput.value = '';
    }

    resultBox.hidden = true;

    showStatus('Mode ' + mode + ' dipilih.');
}

modeInputs.forEach(input => {

    input.addEventListener('change', updatePermitFields);

});

updatePermitFields();