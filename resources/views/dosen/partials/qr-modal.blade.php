<!-- QR Modal Partial -->
<div id="qr-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-xl mx-4">
        <div class="flex items-center justify-between p-4 border-b">
            <div>
                <h3 id="qr-modal-title" class="text-lg font-semibold">QR Code Absensi</h3>
                <p id="qr-modal-sub" class="text-sm text-gray-600">&nbsp;</p>
            </div>
            <div class="flex items-center gap-2">
                <button id="qr-modal-close" class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded">Tutup</button>
            </div>
        </div>

        <div class="p-6">
            <div class="flex justify-center mb-4">
                <div id="qr-modal-qrcode" class="p-4 bg-white border-4 border-gray-200 rounded-lg" style="width:320px;height:320px;display:flex;align-items:center;justify-content:center;">
                    <p class="text-gray-500">Generating QR Code...</p>
                </div>
            </div>

            <div class="text-center mb-4">
                <p class="text-sm text-gray-600 mb-1">Token QR:</p>
                <p id="qr-modal-token" class="font-mono text-sm font-semibold text-gray-800 break-all"></p>
            </div>

            <div class="flex gap-3">
                <button id="qr-modal-back" class="flex-1 text-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition">Kembali</button>

                <form id="qr-modal-toggle-form" method="POST" class="flex-1">
                    @csrf
                    @method('PATCH')
                    <button id="qr-modal-toggle" type="submit" class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition">🔒 Tutup QR Code</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- QRCode lib + modal script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    (function(){
        // avoid re-declaring if included multiple times
        if(window.__qr_modal_initialized) return; window.__qr_modal_initialized = true;

        const modal = document.getElementById('qr-modal');
        const qrContainer = document.getElementById('qr-modal-qrcode');
        const qrTokenEl = document.getElementById('qr-modal-token');
        const qrSub = document.getElementById('qr-modal-sub');
        const closeBtn = document.getElementById('qr-modal-close');
        const backBtn = document.getElementById('qr-modal-back');
        const toggleForm = document.getElementById('qr-modal-toggle-form');
        let qrInstance = null;

        function openModal(opts){
            // opts: {id, token, pertemuan_ke, kelas_id}
            modal.classList.remove('hidden');
            qrContainer.innerHTML = '';
            qrTokenEl.textContent = opts.token;
            qrSub.textContent = 'Pertemuan ' + opts.pertemuan_ke + ' — Kelas #' + opts.kelas_id;

            qrInstance = new QRCode(qrContainer, {
                text: opts.token,
                width: 300,
                height: 300,
                correctLevel: QRCode.CorrectLevel.H,
                colorDark: "#000000",
                colorLight: "#ffffff"
            });

            // set toggle form action
            toggleForm.action = '/dosen/qr/' + opts.id + '/toggle';
        }

        function closeModal(){
            modal.classList.add('hidden');
            qrContainer.innerHTML = '<p class="text-gray-500">Generating QR Code...</p>';
            qrTokenEl.textContent = '';
            if(qrInstance && qrInstance.clear) try{ qrInstance.clear(); }catch(e){}
        }

        // expose openModal for programmatic use
        window.openQrModal = function(opts){ openModal(opts); };

        // attach click handlers for any button with .open-qr-btn
        function bindOpenButtons(){
            document.querySelectorAll('.open-qr-btn').forEach(btn => {
                // avoid duplicating handlers
                if(btn.__qr_bound) return; btn.__qr_bound = true;
                btn.addEventListener('click', function(){
                    const id = this.getAttribute('data-id');
                    const token = this.getAttribute('data-token');
                    const pertemuan = this.getAttribute('data-pertemuan');
                    const kelas = this.getAttribute('data-kelas');
                    openModal({id: id, token: token, pertemuan_ke: pertemuan, kelas_id: kelas});
                });
            });
        }

        // bind now and also bind on future DOMContentLoaded in case partial included early
        if(document.readyState === 'loading'){
            document.addEventListener('DOMContentLoaded', bindOpenButtons);
        } else {
            bindOpenButtons();
        }

        closeBtn.addEventListener('click', function(e){
            e.preventDefault();
            closeModal();
        });

        backBtn.addEventListener('click', function(e){
            e.preventDefault();
            closeModal();
        });

        // close on overlay click
        modal.addEventListener('click', function(e){
            if(e.target === modal) closeModal();
        });
    })();
</script>
