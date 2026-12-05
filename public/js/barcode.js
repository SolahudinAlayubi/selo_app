
document.addEventListener('DOMContentLoaded', function () {
    const successModalEl = document.getElementById('paymentSuccessModal');
    const expiredModalEl = document.getElementById('paymentExpiredModal');

    const successModal = successModalEl ? new bootstrap.Modal(successModalEl, { backdrop: 'static', keyboard: false }) : null;
    const expiredModal = expiredModalEl ? new bootstrap.Modal(expiredModalEl, { backdrop: 'static', keyboard: false }) : null;

    // Suara Notifikasi Pembayaran Berhasil (Web Audio API Chime)
    function playSuccessChime() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();

            // Nada 1
            const osc1 = ctx.createOscillator();
            const gain1 = ctx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
            gain1.gain.setValueAtTime(0.3, ctx.currentTime);
            gain1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
            osc1.connect(gain1);
            gain1.connect(ctx.destination);
            osc1.start(ctx.currentTime);
            osc1.stop(ctx.currentTime + 0.4);

            // Nada 2 (Harmoni lebih tinggi)
            const osc2 = ctx.createOscillator();
            const gain2 = ctx.createGain();
            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(880, ctx.currentTime + 0.15); // A5
            gain2.gain.setValueAtTime(0.35, ctx.currentTime + 0.15);
            gain2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.8);
            osc2.connect(gain2);
            gain2.connect(ctx.destination);
            osc2.start(ctx.currentTime + 0.15);
            osc2.stop(ctx.currentTime + 0.8);
        } catch (e) {
            console.warn('Audio Chime tidak dapat diputar:', e);
        }
    }

    // 1. Fungsi Salin Nomor Virtual Account / E-Wallet
    window.copyVA = function () {
        const vaEl = document.getElementById('vaNumberText');
        if (vaEl) {
            const rawNumber = vaEl.innerText.replace(/[\s\-]/g, '');
            navigator.clipboard.writeText(rawNumber).then(() => {
                alert('Nomor pembayaran (' + rawNumber + ') berhasil disalin ke clipboard!');
            }).catch(err => {
                console.error('Gagal menyalin:', err);
                prompt('Silakan salin nomor pembayaran di bawah ini:', rawNumber);
            });
        }
    };

    // 2. Tampilkan Modal Sukses
    let hasShownSuccess = false;
    function triggerPaymentSuccess(orderData) {
        if (hasShownSuccess) return;
        hasShownSuccess = true;

        if (timerInterval) clearInterval(timerInterval);
        if (checkStatusInterval) clearInterval(checkStatusInterval);

        playSuccessChime();
        if (successModal) {
            successModal.show();
        }
    }

    // 3. Tampilkan Modal Kadaluarsa / Batal (10 Menit Habis)
    let hasShownExpired = false;
    function triggerPaymentExpired() {
        if (hasShownExpired || hasShownSuccess) return;
        hasShownExpired = true;

        if (timerInterval) clearInterval(timerInterval);
        if (checkStatusInterval) clearInterval(checkStatusInterval);

        // Kirim request pembatalan ke backend jika belum
        fetch(BASEURL + '/pesanan/cancelOrderAuto/' + orderId, { method: 'POST' }).catch(() => {});

        const timerEl = document.getElementById('countdownTimer');
        if (timerEl) {
            timerEl.innerText = "00:00 (Dibatalkan)";
            timerEl.classList.remove('bg-dark');
            timerEl.classList.add('bg-danger');
        }

        if (expiredModal) {
            expiredModal.show();
        }
    }

    // Periksa status awal saat pertama kali halaman dimuat
    if (typeof isPaidInitial !== 'undefined' && isPaidInitial) {
        triggerPaymentSuccess();
        return;
    }
    if (typeof isCancelledInitial !== 'undefined' && isCancelledInitial) {
        triggerPaymentExpired();
        return;
    }

    // 4. Countdown Timer 10 Menit (Dibatasi maksimal 10 menit = 600 detik)
    let timeLeft = typeof remainingSeconds !== 'undefined' ? Math.min(600, Math.max(0, parseInt(remainingSeconds))) : 600;
    const timerEl = document.getElementById('countdownTimer');
    let timerInterval = null;

    function updateTimerDisplay() {
        if (!timerEl) return;
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            triggerPaymentExpired();
        } else {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerEl.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
    }

    updateTimerDisplay();

    if (timeLeft > 0) {
        timerInterval = setInterval(() => {
            timeLeft--;
            updateTimerDisplay();
        }, 1000);
    } else {
        triggerPaymentExpired();
    }

    // 5. Auto-Polling Deteksi Uang Masuk Setiap 2 Detik
    // Terhubung langsung ke database: Begitu status berubah jadi 1, popup otomatis muncul
    let checkStatusInterval = setInterval(() => {
        if (typeof BASEURL !== 'undefined' && typeof orderId !== 'undefined') {
            fetch(BASEURL + '/pesanan/checkStatus/' + orderId)
                .then(res => res.json())
                .then(data => {
                    if (data.is_paid) {
                        triggerPaymentSuccess(data.order);
                    } else if (data.is_cancelled) {
                        triggerPaymentExpired();
                    }
                })
                .catch(() => {});
        }
    }, 2000);

    // 6. Shortcut Pengujian / Demo Uang Masuk:
    // Tekan tombol 'P' pada keyboard atau klik 2x gambar QR code untuk mensimulasikan uang masuk
    document.addEventListener('keydown', function (e) {
        if ((e.key === 'p' || e.key === 'P') && !hasShownSuccess && !hasShownExpired) {
            console.log('Simulasi uang masuk dipicu via keyboard...');
            fetch(BASEURL + '/pesanan/simulatePay/' + orderId).catch(() => {});
        }
    });

    const qrImg = document.getElementById('qrCodeImage');
    if (qrImg) {
        qrImg.addEventListener('dblclick', function () {
            console.log('Simulasi uang masuk dipicu via double-click QR...');
            fetch(BASEURL + '/pesanan/simulatePay/' + orderId).catch(() => {});
        });
    }
});
