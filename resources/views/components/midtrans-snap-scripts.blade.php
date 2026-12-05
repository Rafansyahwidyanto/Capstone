@pushOnce('scripts')
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    window.GasproMidtrans = window.GasproMidtrans || {
        syncUrl: "{{ route('midtrans.sync-status') }}",
        csrfToken: "{{ csrf_token() }}",

        async syncStatus(midtransOrderId, orderId = null) {
            try {
                const response = await fetch(this.syncUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                    },
                    body: JSON.stringify({
                        midtrans_order_id: midtransOrderId || '',
                        order_id: orderId || null,
                    }),
                });
                return await response.json();
            } catch (err) {
                console.error('Midtrans syncStatus error:', err);
                return { success: false, message: 'Gagal menyinkronkan status pembayaran.' };
            }
        },

        openSnap(snapToken, options = {}) {
            const {
                midtransOrderId = '',
                orderId = null,
                successUrl = "{{ route('user.profile') }}",
                pendingUrl = "{{ route('user.profile') }}",
                closeUrl = "{{ route('user.profile') }}",
                onError = null,
            } = options;

            if (!snapToken) {
                if (typeof window.showGasproToast === 'function') {
                    window.showGasproToast('Token pembayaran Midtrans tidak tersedia.');
                }
                return;
            }

            if (typeof window.snap === 'undefined' || typeof window.snap.pay !== 'function') {
                if (typeof window.showGasproToast === 'function') {
                    window.showGasproToast('Midtrans Snap gagal dimuat. Pastikan MIDTRANS_CLIENT_KEY di .env valid & koneksi aktif.');
                }
                if (typeof onError === 'function') {
                    onError({ message: 'Snap script unavailable' });
                }
                return;
            }

            window.snap.pay(snapToken, {
                onSuccess: async () => {
                    if (typeof window.showGasproToast === 'function') {
                        window.showGasproToast('Pembayaran berhasil! Memverifikasi status pesanan...');
                    }
                    await this.syncStatus(midtransOrderId, orderId);
                    window.location.href = successUrl;
                },
                onPending: async () => {
                    if (typeof window.showGasproToast === 'function') {
                        window.showGasproToast('Pembayaran menunggu penyelesaian. Mengalihkan ke riwayat pesanan...');
                    }
                    await this.syncStatus(midtransOrderId, orderId);
                    window.location.href = pendingUrl;
                },
                onError: (result) => {
                    const errMsg = (result && result.status_message)
                        ? result.status_message
                        : 'Pembayaran gagal diproses oleh Midtrans. Anda dapat mencoba ulang dari Riwayat Pesanan.';
                    if (typeof window.showGasproToast === 'function') {
                        window.showGasproToast(errMsg);
                    }
                    if (typeof onError === 'function') {
                        onError(result);
                    }
                },
                onClose: () => {
                    if (typeof window.showGasproToast === 'function') {
                        window.showGasproToast('Jendela pembayaran ditutup. Anda dapat melanjutkan bayar melalui Riwayat Pesanan.');
                    }
                    if (closeUrl) {
                        window.location.href = closeUrl;
                    }
                },
            });
        },
    };
</script>
@endPushOnce
