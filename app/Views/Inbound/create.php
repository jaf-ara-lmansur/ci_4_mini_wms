
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Catat Barang Masuk') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #1cd019;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: bold;
        }

        input, select, textarea {
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            font-size: 13px;
            text-decoration: none;
            color: #fff;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .btn-primary { background: #007bff; }
        .btn-success { background: #198754; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #ffc107; color: #222; }
        .btn-secondary { background: #6c757d; }

        .btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        #qr_reader {
            width: 100%;
            max-width: 450px;
            margin: 15px auto;
        }

        #scan_status {
            font-size: 13px;
            margin: 10px 0;
            color: #555;
        }

        .scanner-area {
            margin-bottom: 20px;
        }

        /* MODAL */
        .scan-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0,0,0,.65);
            display: none;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .scan-modal-content {
            background: #fff;
            width: 100%;
            max-width: 420px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,.2);
            box-sizing: border-box;
        }

        .scan-modal-content h3 {
            margin-top: 0;
        }

        .product-detail {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .product-detail p {
            margin: 9px 0;
            font-size: 14px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin: 15px 0;
        }

        .modal-actions button {
            flex: 1;
        }

        #btn_cancel_scan {
            width: 100%;
            margin-top: 10px;
        }

        .question {
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1><?= esc($title ?? 'Catat Barang Masuk') ?></h1>

    <!-- VALIDATION ERRORS -->
    <?php if (!empty(session()->getFlashdata('errors'))): ?>
        <div style="color:red;">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- SCANNER AREA -->
    <div class="scanner-area">

        <button type="button"
                id="btn_toggle_scanner"
                class="btn btn-primary">
            Scan Barcode
        </button>

        <p id="scan_status">
            Klik tombol Scan Barcode untuk memulai.
        </p>

        <div id="qr_reader" style="display:none;"></div>

    </div>

    <!-- INBOUND FORM -->
    <form id="inboundForm"
          action="<?= site_url('inbound/store') ?>"
          method="post">

        <?= csrf_field() ?>

        <!-- ITEM -->
        <div class="form-group">

            <label for="item_id">Item:</label>

            <select id="item_id" name="item_id" required>

                <option value="">-- Pilih Barang --</option>

                <?php foreach ($items as $item): ?>

                    <option
                        value="<?= esc((string) $item['id']) ?>"
                        data-sku="<?= esc(strtolower(trim((string) ($item['sku'] ?? '')))) ?>"
                        <?= (string) old('item_id') === (string) $item['id'] ? 'selected' : '' ?>>

                        <?= esc($item['sku'] . ' - ' . $item['item_name']) ?>
                        (Stok: <?= esc($item['current_stock']) ?>)

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- QUANTITY -->
        <div class="form-group">

            <label for="quantity">Quantity:</label>

            <input
                type="number"
                id="quantity"
                name="quantity"
                min="1"
                value="<?= esc(old('quantity', 1)) ?>"
                required>

        </div>

        <!-- QA STATUS -->
         <div class="form-group">
         <label for="qa_status">QA Status:</label>

        <select name="qa_status" id="qa_status"required>
             <?php $selectedQA = old('qa_status', 'passed'); ?>
            <option value="">-- Pilih Status --</option>
            <option value="passed" <?= $selectedQA === 'passed' ? 'selected' : '' ?>>Passed</option>
            <option value="hold" <?= $selectedQA === 'hold' ? 'selected' : '' ?>>Hold</option>
            <option value="rejected" <?= $selectedQA === 'rejected' ? 'selected' : '' ?>>Rejected</option>

        </select>

        <!-- <input
            type="hidden"
            id="qa_status"
            name="qa_status"
            value="<?= esc(old('qa_status', '')) ?>"
            required> -->
        </div>

        <!-- NOTES -->
        <div class="form-group">

            <label for="notes">Notes:</label>

            <textarea
                id="notes"
                name="notes"
                rows="3"><?= esc(old('notes', '')) ?></textarea>

        </div>

        <!-- SUBMIT -->
        <button type="submit" id="btn_submit" class="btn btn-success">
            Submit Inbound
        </button>

    </form>

</div>


<!-- ================================== -->
<!-- PRODUCT DETAIL MODAL -->
<!-- ================================== -->

<div id="scanProductModal" class="scan-modal">

    <div class="scan-modal-content">

        <h3>Detail Produk</h3>

        <p>Barcode berhasil dipindai.</p>

        <div class="product-detail">

            <p>
                <strong>Nama Produk:</strong><br>
                <span id="modal_product_name">-</span>
            </p>

            <p>
                <strong>SKU:</strong><br>
                <span id="modal_product_sku">-</span>
            </p>

            <p>
                <strong>Quantity:</strong><br>
                <span id="modal_product_qty">-</span>
            </p>

            <p>
                <strong>Current Stock:</strong><br>
                <span id="modal_product_stock">-</span>
            </p>

        </div>

        <p class="question">
            Apakah kondisi produk OK?
        </p>

        <!-- PILIHAN YES / NO -->
        <div id="conditionButtons" class="modal-actions">

            <button type="button"
                    id="btn_status_ok"
                    class="btn btn-success">
                YES - OK
            </button>

            <button type="button"
                    id="btn_status_no"
                    class="btn btn-danger">
                NO
            </button>

        </div>

        <!-- PILIHAN HOLD / REJECTED -->
        <div id="otherStatusButtons" style="display:none;">

            <p class="question">
                Pilih status kondisi produk:
            </p>

            <div class="modal-actions">

                <button type="button"
                        id="btn_status_hold"
                        class="btn btn-warning">
                    HOLD
                </button>

                <button type="button"
                        id="btn_status_rejected"
                        class="btn btn-danger">
                    REJECTED
                </button>

            </div>

            <button type="button"
                    id="btn_back_status"
                    class="btn btn-secondary"
                    style="width:100%;">
                Kembali
            </button>

        </div>

        <!-- CANCEL -->
        <button type="button"
                id="btn_cancel_scan"
                class="btn btn-secondary">
            Batal / Scan Ulang
        </button>

    </div>

</div>


<!-- POPUP QA NOTES -->
<div id="qaNotesModal" class="scan-modal" style="display:none;">

    <div class="scan-modal-content">

        <h3 id="qaNotesTitle">Alasan Kondisi Produk</h3>

        <p id="qaNotesDescription">
            Tuliskan alasan kondisi produk.
        </p>

        <div class="form-group">

            <label for="qa_notes_input">
                Rincian / Notes:
            </label>

            <textarea
                id="qa_notes_input"
                rows="4"
                placeholder="Contoh: Kemasan rusak, terdapat goresan, atau jumlah barang tidak sesuai..."
                style="width:100%; box-sizing:border-box;"
            ></textarea>

        </div>

        <div class="modal-actions">

            <button type="button"
                    id="btn_confirm_qa_notes"
                    class="btn btn-success">
                Konfirmasi
            </button>

            <button type="button"
                    id="btn_cancel_qa_notes"
                    class="btn btn-secondary">
                Kembali
            </button>

        </div>

    </div>

</div>


<!-- HTML5 QRCODE LIBRARY -->
<script src="https://unpkg.com/html5-qrcode"
        type="text/javascript"></script>


<script>

document.addEventListener('DOMContentLoaded', function() {

    // ELEMENTS
    const formEl = document.getElementById('inboundForm');

    const readerEl = document.getElementById('qr_reader');
    const toggleBtn = document.getElementById('btn_toggle_scanner');
    const statusEl = document.getElementById('scan_status');

    const itemSelect = document.getElementById('item_id');
    const qtyInput = document.getElementById('quantity');
    const qaStatus = document.getElementById('qa_status');

    const modal = document.getElementById('scanProductModal');

    const conditionButtons = document.getElementById('conditionButtons');
    const otherStatusButtons = document.getElementById('otherStatusButtons');

    const btnOK = document.getElementById('btn_status_ok');
    const btnNO = document.getElementById('btn_status_no');
    const btnHold = document.getElementById('btn_status_hold');
    const btnRejected = document.getElementById('btn_status_rejected');

    const btnBack = document.getElementById('btn_back_status');
    const btnCancel = document.getElementById('btn_cancel_scan');

    const btnSubmit = document.getElementById('btn_submit');

const qaNotesModal = document.getElementById('qaNotesModal');
const qaNotesInput = document.getElementById('qa_notes_input');

const qaNotesTitle = document.getElementById('qaNotesTitle');
const qaNotesDescription = document.getElementById('qaNotesDescription');

const btnConfirmNotes = document.getElementById('btn_confirm_qa_notes');
const btnCancelNotes = document.getElementById('btn_cancel_qa_notes');

const notesInput = document.getElementById('notes');

let pendingQAStatus = '';


    let html5Qrcode = null;
    let isScanning = false;
    let isSubmitting = false;
    let scanProcessed = false;

    // ==================================
    // PARSE BARCODE
    // FORMAT: SKU:QTY
    // ==================================

    function parseSkuQty(decodedText) {

        const raw = String(decodedText || '').trim();

        const parts = raw.split(':');

        if (parts.length !== 2) {
            return null;
        }

        const sku = parts[0].trim().toLowerCase();
        const qtyText = parts[1].trim();

        if (!sku || !/^[1-9]\d*$/.test(qtyText)) {
            return null;
        }

        const qty = Number(qtyText);

        if (!Number.isSafeInteger(qty)) {
            return null;
        }

        return {
            sku: sku,
            qty: qty
        };
    }


    // ==================================
    // FIND ITEM BY SKU
    // ==================================

    function findItemBySku(sku) {

        if (!itemSelect) return null;

        for (let i = 0; i < itemSelect.options.length; i++) {

            const option = itemSelect.options[i];

            const optionSku = (
                option.getAttribute('data-sku') || ''
            ).trim().toLowerCase();

            if (optionSku === sku) {
                return option;
            }

        }

        return null;
    }


    // ==================================
    // STOP CAMERA
    // ==================================

    async function stopScanner() {

        if (html5Qrcode && isScanning) {

            try {

                await html5Qrcode.stop();
                await html5Qrcode.clear();

            } catch (error) {

                console.error('Error stopping scanner:', error);

            }

        }

        isScanning = false;

        readerEl.style.display = 'none';

        toggleBtn.textContent = 'Scan Barcode';

    }


    // ==================================
    // SHOW PRODUCT DETAIL
    // ==================================

    function showProductModal(option, parsed) {

        const productName = option.textContent.trim();

        const productSku = parsed.sku.toUpperCase();

        const productStock = option.textContent.match(/\(Stok:\s*([^)]+)\)/i);

        document.getElementById('modal_product_name').textContent =
            productName.replace(/\s*\(Stok:.*\)$/i, '');

        document.getElementById('modal_product_sku').textContent =
            productSku;

        document.getElementById('modal_product_qty').textContent =
            parsed.qty;

        document.getElementById('modal_product_stock').textContent =
            productStock ? productStock[1] : '-';

        // Isi form
        itemSelect.value = option.value;

        itemSelect.dispatchEvent(new Event('change', {
            bubbles: true
        }));

        qtyInput.value = parsed.qty;

        // Reset pilihan QA
        qaStatus.value = '';

        conditionButtons.style.display = 'flex';
        otherStatusButtons.style.display = 'none';

        // Tampilkan modal
        modal.style.display = 'flex';

    }


    // ==================================
    // SUBMIT INBOUND
    // ==================================

    function submitInbound(status) {

        if (isSubmitting) return;

        const allowedStatus = ['passed', 'hold', 'rejected'];

        if (!allowedStatus.includes(status)) {
            alert('Status QA tidak valid.');
            return;
        }

        if (!itemSelect.value || !qtyInput.value) {
            alert('Data produk belum lengkap.');
            return;
        }

        qaStatus.value = status;

        isSubmitting = true;

        btnOK.disabled = true;
        btnNO.disabled = true;
        btnHold.disabled = true;
        btnRejected.disabled = true;

        btnSubmit.disabled = true;

        statusEl.textContent = 'Menyimpan data inbound...';

        // Submit form
        if (typeof formEl.requestSubmit === 'function') {

            formEl.requestSubmit();

        } else {

            formEl.submit();

        }

    }


    // ==================================
    // BARCODE SUCCESS
    // ==================================

    async function onScanSuccess(decodedText) {

        if (scanProcessed || isSubmitting) return;

        const parsed = parseSkuQty(decodedText);

        // Validasi format barcode
        if (!parsed) {

            statusEl.textContent =
                'Barcode tidak valid! Format harus SKU:QTY';

            return;
        }

        // Cari produk
        const matchedItem = findItemBySku(parsed.sku);

        if (!matchedItem) {

            statusEl.textContent =
                'Produk dengan SKU ' + parsed.sku + ' tidak ditemukan.';

            return;
        }

        // Cegah scan berulang
        scanProcessed = true;

        statusEl.textContent = 'Barcode berhasil dibaca.';

        // Stop kamera
        await stopScanner();

        // Tampilkan detail produk
        showProductModal(matchedItem, parsed);

    }


    // ==================================
    // START / STOP SCANNER
    // ==================================

    toggleBtn.addEventListener('click', async function() {

        if (isScanning) {

            await stopScanner();

            statusEl.textContent = 'Kamera nonaktif.';

            return;
        }

        if (typeof Html5Qrcode === 'undefined') {

            statusEl.textContent =
                'Library Html5Qrcode tidak ditemukan.';

            return;
        }

        scanProcessed = false;

        readerEl.style.display = 'block';

        statusEl.textContent = 'Mengaktifkan kamera...';

        html5Qrcode = html5Qrcode ||
            new Html5Qrcode('qr_reader');

        try {

            await html5Qrcode.start(

                { facingMode: 'environment' },

                {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                },

                onScanSuccess,

                function() {}

            );

            isScanning = true;

            toggleBtn.textContent = 'Stop Scanner';

            statusEl.textContent =
                'Kamera aktif. Arahkan ke barcode produk.';

        } catch (error) {

            console.error('Error starting camera:', error);

            readerEl.style.display = 'none';

            isScanning = false;

            statusEl.textContent =
                'Gagal mengaktifkan kamera. Periksa izin kamera.';

        }

    });


    // ==================================
    // YES - PASSED
    // ==================================

    btnOK.addEventListener('click', function() {

        submitInbound('passed');

    });


    // ==================================
    // NO - SHOW HOLD / REJECTED
    // ==================================

    btnNO.addEventListener('click', function() {

        conditionButtons.style.display = 'none';

        otherStatusButtons.style.display = 'block';

    });


    
// ==================================
// SHOW QA NOTES POPUP
// ==================================

function showQANotesPopup(status) {

    pendingQAStatus = status;

    qaNotesInput.value = '';

    if (status === 'hold') {

        qaNotesTitle.textContent = 'Alasan HOLD';

        qaNotesDescription.textContent =
            'Produk akan ditahan. Tuliskan alasan mengapa produk harus berstatus HOLD.';

    } else if (status === 'rejected') {

        qaNotesTitle.textContent = 'Alasan REJECTED';

        qaNotesDescription.textContent =
            'Produk akan ditolak. Tuliskan alasan mengapa produk harus berstatus REJECTED.';

    }

    qaNotesModal.style.display = 'flex';

    setTimeout(function() {
        qaNotesInput.focus();
    }, 100);
}


// ==================================
// HOLD
// ==================================

btnHold.addEventListener('click', function() {

    showQANotesPopup('hold');

});


// ==================================
// REJECTED
// ==================================

btnRejected.addEventListener('click', function() {

    showQANotesPopup('rejected');

});


// ==================================
// CONFIRM NOTES AND SUBMIT
// ==================================

btnConfirmNotes.addEventListener('click', function() {

    const notes = qaNotesInput.value.trim();

    if (!notes) {

        alert('Alasan HOLD / REJECTED wajib diisi.');

        qaNotesInput.focus();

        return;
    }

    // Salin isi popup ke textarea notes utama
    notesInput.value = notes;

    // Tutup popup notes
    qaNotesModal.style.display = 'none';

    // Submit dengan status yang dipilih
    submitInbound(pendingQAStatus);

});


// ==================================
// CANCEL NOTES
// ==================================

btnCancelNotes.addEventListener('click', function() {

    qaNotesModal.style.display = 'none';

    pendingQAStatus = '';

});



    // ==================================
    // BACK TO YES / NO
    // ==================================

    btnBack.addEventListener('click', function() {

        otherStatusButtons.style.display = 'none';

        conditionButtons.style.display = 'flex';

    });


    // ==================================
    // CANCEL / RESCAN
    // ==================================

    btnCancel.addEventListener('click', function() {

        modal.style.display = 'none';

        // Reset data scan
        itemSelect.value = '';
        qtyInput.value = 1;
        qaStatus.value = '';

        itemSelect.dispatchEvent(new Event('change', {
            bubbles: true
        }));

        conditionButtons.style.display = 'flex';

        otherStatusButtons.style.display = 'none';

        scanProcessed = false;

        isSubmitting = false;

        statusEl.textContent =
            'Scan dibatalkan. Silakan scan ulang.';

    });


    // ==================================
    // PREVENT SUBMIT WITHOUT QA STATUS
    // ==================================

    formEl.addEventListener('submit', function(event) {

        if (!qaStatus.value) {

            event.preventDefault();

            alert('Silakan scan barcode dan tentukan status QA terlebih dahulu.');

            return;
        }

    });

});

</script>

</body>
</html>
