@extends('layouts.app')
@section('title', 'Buat Pesanan Baru')

@push('styles')
<style>
    .step-indicator { display: flex; gap: 0; }
    .step { flex: 1; padding: 10px 16px; text-align: center; font-size: 12px; font-weight: 500;
            border-top: 3px solid #e8e8e8; color: #737373; }
    .step.active { border-top-color: #f97316; color: #0f0f0f; }
    .step.done   { border-top-color: #0f0f0f; color: #0f0f0f; }
    .form-input  { @apply w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 transition-colors bg-white; }
    .form-label  { @apply block text-xs font-medium text-ink-700 uppercase tracking-wide mb-1.5; }
    .form-error  { @apply text-red-500 text-xs mt-1; }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">

    {{-- Header --}}
    <div class="mb-8 fade-up">
        <div class="text-press text-xs font-medium uppercase tracking-widest mb-1">Pemesanan</div>
        <h1 class="font-display text-3xl font-700 text-ink-900">Buat Pesanan Baru</h1>
        <p class="text-ink-500 text-sm mt-1">Tidak perlu mendaftar. Cukup isi data di bawah dan upload file desain kamu.</p>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <x-alert type="error" class="mb-6">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- ── SECTION 1: Data Customer ─────────────────────── --}}
        <div class="bg-white border border-ink-100 p-6 fade-up fade-up-1">
            <div class="flex items-center gap-3 mb-5">
                <span class="w-7 h-7 bg-ink-900 text-white flex items-center justify-center text-xs font-display font-700">1</span>
                <h2 class="font-display font-600 text-ink-900">Data Pemesan</h2>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                           placeholder="Contoh: Budi Santoso"
                           class="form-input @error('customer_name') border-red-400 @enderror" required>
                    @error('customer_name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Nomor WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}"
                           placeholder="08xxxxxxxxxx"
                           class="form-input @error('customer_phone') border-red-400 @enderror" required>
                    @error('customer_phone') <p class="form-error">{{ $message }}</p> @enderror
                    <p class="text-xs text-ink-400 mt-1">Digunakan untuk notifikasi status pesanan</p>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">Email <span class="text-ink-400 font-normal normal-case">(opsional)</span></label>
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                           placeholder="email@domain.com"
                           class="form-input @error('customer_email') border-red-400 @enderror">
                    @error('customer_email') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- ── SECTION 2: Pilih Produk ───────────────────────── --}}
        <div class="bg-white border border-ink-100 p-6 fade-up fade-up-2">
            <div class="flex items-center gap-3 mb-5">
                <span class="w-7 h-7 bg-ink-900 text-white flex items-center justify-center text-xs font-display font-700">2</span>
                <h2 class="font-display font-600 text-ink-900">Detail Pesanan</h2>
            </div>

            <div id="order-items" class="space-y-4">
                {{-- Item Row Template --}}
                <div class="order-item border border-ink-100 p-4 relative">
                    <div class="grid md:grid-cols-3 gap-3">
                        <div>
                            <label class="form-label">Produk <span class="text-red-500">*</span></label>
                            <select name="items[0][product_id]" class="form-input product-select" required onchange="onProductChange(this)">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                            data-min="{{ $product->min_order }}"
                                            data-unit="{{ $product->unit }}"
                                            data-has-size="{{ in_array($product->category, ['banner','spanduk','sticker']) ? '1' : '0' }}"
                                            {{ old('items.0.product_id') == $product->id || request('product') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} — Rp{{ number_format($product->price,0,',','.') }}/{{ $product->unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Jumlah <span class="text-red-500">*</span></label>
                            <input type="number" name="items[0][quantity]" value="{{ old('items.0.quantity', 1) }}"
                                   min="1" class="form-input qty-input" required oninput="calcSubtotal(this)">
                        </div>
                        <div>
                            <label class="form-label">Finishing</label>
                            <select name="items[0][finishing]" class="form-input">
                                <option value="tanpa_laminasi">Tanpa Laminasi</option>
                                <option value="laminasi_glossy">Laminasi Glossy</option>
                                <option value="laminasi_doff">Laminasi Doff</option>
                                <option value="uv_glossy">UV Glossy</option>
                            </select>
                        </div>

                        {{-- Size fields (hidden unless banner/spanduk/sticker) --}}
                        <div class="size-fields hidden md:col-span-2 grid grid-cols-2 gap-3">
                            <div>
                                <label class="form-label">Lebar (cm)</label>
                                <input type="number" name="items[0][width]" placeholder="cth: 300" class="form-input" step="0.1">
                            </div>
                            <div>
                                <label class="form-label">Tinggi (cm)</label>
                                <input type="number" name="items[0][height]" placeholder="cth: 200" class="form-input" step="0.1">
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <label class="form-label">Catatan Item</label>
                            <input type="text" name="items[0][notes]" placeholder="Cth: warna cerah, eyelet di semua sudut, dll."
                                   class="form-input">
                        </div>
                    </div>
                    <div class="mt-2 text-right text-xs text-ink-500 subtotal-display"></div>
                </div>
            </div>

            <button type="button" onclick="addItem()"
                    class="mt-4 w-full border border-dashed border-ink-300 text-ink-500 text-sm py-2.5 hover:border-ink-900 hover:text-ink-900 transition-colors">
                + Tambah Produk Lain
            </button>
        </div>

        {{-- ── SECTION 3: Upload File Desain ────────────────── --}}
        <div class="bg-white border border-ink-100 p-6 fade-up fade-up-2">
            <div class="flex items-center gap-3 mb-2">
                <span class="w-7 h-7 bg-ink-900 text-white flex items-center justify-center text-xs font-display font-700">3</span>
                <h2 class="font-display font-600 text-ink-900">Upload File Desain</h2>
            </div>
            <p class="text-xs text-ink-400 mb-4 ml-10">Format: PDF, PNG, JPG, AI, CDR. Maks. 20MB per file. Resolusi minimal 300dpi.</p>

            <div class="border-2 border-dashed border-ink-200 p-8 text-center hover:border-press transition-colors cursor-pointer"
                 onclick="document.getElementById('design-files').click()">
                <div class="text-3xl mb-2">📂</div>
                <div class="text-sm font-medium text-ink-700">Klik untuk pilih file desain</div>
                <div class="text-xs text-ink-400 mt-1">atau drag & drop file ke sini</div>
                <div id="file-names" class="mt-3 text-xs text-press"></div>
            </div>
            <input type="file" id="design-files" name="design_files[]" class="hidden"
                   multiple accept=".pdf,.png,.jpg,.jpeg,.ai,.cdr"
                   onchange="showFileNames(this)">
            @error('design_files') <p class="form-error mt-2">{{ $message }}</p> @enderror
            @error('design_files.*') <p class="form-error mt-2">{{ $message }}</p> @enderror
        </div>

        {{-- ── SECTION 4: Pengiriman & Catatan ─────────────── --}}
        <div class="bg-white border border-ink-100 p-6 fade-up fade-up-3">
            <div class="flex items-center gap-3 mb-5">
                <span class="w-7 h-7 bg-ink-900 text-white flex items-center justify-center text-xs font-display font-700">4</span>
                <h2 class="font-display font-600 text-ink-900">Pengiriman & Catatan</h2>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="form-label">Metode Pengambilan <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 border border-ink-200 p-3 cursor-pointer has-[:checked]:border-ink-900 has-[:checked]:bg-ink-50 transition-all">
                            <input type="radio" name="delivery_type" value="pickup" {{ old('delivery_type','pickup') === 'pickup' ? 'checked' : '' }}
                                   onchange="toggleDelivery(this)">
                            <div>
                                <div class="text-sm font-medium">Ambil di Toko</div>
                                <div class="text-xs text-ink-400">Gratis, siap setelah proses selesai</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 border border-ink-200 p-3 cursor-pointer has-[:checked]:border-ink-900 has-[:checked]:bg-ink-50 transition-all">
                            <input type="radio" name="delivery_type" value="delivery" {{ old('delivery_type') === 'delivery' ? 'checked' : '' }}
                                   onchange="toggleDelivery(this)">
                            <div>
                                <div class="text-sm font-medium">Dikirim ke Alamat</div>
                                <div class="text-xs text-ink-400">Biaya pengiriman Rp. 4000 </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="delivery-address-field" class="{{ old('delivery_type') === 'delivery' ? '' : 'hidden' }}">
                    <label class="form-label">Alamat Pengiriman <span class="text-red-500">*</span></label>
                    <textarea name="delivery_address" rows="2"
                              placeholder="Jl. Nama Jalan No. XX, Kelurahan, Kecamatan, Kota, Kode Pos"
                              class="form-input @error('delivery_address') border-red-400 @enderror">{{ old('delivery_address') }}</textarea>
                    @error('delivery_address') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Target Selesai</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}"
                           min="{{ now()->addDay()->format('Y-m-d') }}"
                           class="form-input">
                    <p class="text-xs text-ink-400 mt-1">Kosongkan jika mengikuti estimasi normal kami (2-3 hari kerja)</p>
                </div>

                <div>
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="notes" rows="2" cols="50"
                              placeholder="Instruksi khusus, warna preferensi, dsb."
                              class="form-input">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        {{-- ── Total & Submit ────────────────────────────────── --}}
        <div class="bg-ink-900 text-white p-6 fade-up fade-up-3">
            <div class="flex items-center justify-between mb-4">
                <span class="text-ink-300 text-sm">Estimasi Total</span>
                <span class="font-display text-2xl font-700" id="grand-total">Rp 0</span>
            </div>
            <p class="text-ink-400 text-xs mb-5">Total final akan dikonfirmasi oleh admin setelah pesanan diproses. Biaya pengiriman sebesar Rp 4.000 akan otomatis ditambahkan jika memilih delivery.</p>
            <button type="submit"
                    class="btn-press w-full bg-press text-white font-display font-600 py-3 text-center shadow-[4px_4px_0px_#c2410c] hover:shadow-[2px_2px_0px_#c2410c] transition-all">
                Kirim Pesanan →
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
let itemIndex = 1;
const SHIPPING_COST = 4000; // Ongkos kirim flat jika delivery
 
// ── Helper: hitung harga 1 item ─────────────────────────────────────────────
// Perlu konsisten dengan logika di OrderController@store:
//   - Produk banner/spanduk/sticker dengan dimensi → harga per m²
//   - Produk lain → harga per qty
function getItemSubtotal(itemEl) {
    const select  = itemEl.querySelector('.product-select');
    const opt     = select?.options[select?.selectedIndex];
    if (!opt || !opt.value) return 0;
 
    const price    = parseFloat(opt.dataset.price  || 0);
    const hasSize  = opt.dataset.hasSize === '1';
    const qty      = parseFloat(itemEl.querySelector('.qty-input')?.value || 0);
    const width    = parseFloat(itemEl.querySelector('.width-input')?.value  || 0);
    const height   = parseFloat(itemEl.querySelector('.height-input')?.value || 0);
 
    let unitPrice = price;
 
    // Sama persis dengan logika controller:
    // jika produk berukuran dan dimensi diisi → kalikan per m²
    if (hasSize && width > 0 && height > 0) {
        const m2  = (width / 100) * (height / 100);
        unitPrice = price * m2;
    }
 
    return unitPrice * qty;
}
 
// ── Update subtotal 1 item & grand total ─────────────────────────────────────
function recalcItem(itemEl) {
    const sub = getItemSubtotal(itemEl);
    const display = itemEl.querySelector('.subtotal-display');
    if (display) {
        display.textContent = sub > 0
            ? 'Subtotal: Rp ' + sub.toLocaleString('id-ID')
            : '';
    }
    updateGrandTotal();
}
 
// ── Update grand total dari semua item ───────────────────────────────────────
function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.order-item').forEach(el => {
        total += getItemSubtotal(el);
    });
    // Tambah ongkos kirim jika delivery dipilih
    const deliverySelected = document.querySelector('input[name="delivery_type"]:checked')?.value === 'delivery';
    if (deliverySelected) {
        total += SHIPPING_COST;
    }
 
    // Tampilkan rincian di grand total
    const shippingInfo = document.getElementById('shipping-info');
    if (shippingInfo) {
        if (deliverySelected) {
            shippingInfo.textContent = '(sudah termasuk ongkos kirim Rp ' + SHIPPING_COST.toLocaleString('id-ID') + ')';
            shippingInfo.classList.remove('hidden');
        } else {
            shippingInfo.classList.add('hidden');
        }
    }
 
    document.getElementById('grand-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
 
// ── Saat produk dipilih ───────────────────────────────────────────────────────
function onProductChange(select) {
    const opt     = select.options[select.selectedIndex];
    const hasSize = opt?.dataset.hasSize === '1';
    const itemEl  = select.closest('.order-item');
    const sizeDiv = itemEl.querySelector('.size-fields');
 
    // Tampilkan/sembunyikan field dimensi
    if (sizeDiv) sizeDiv.classList.toggle('hidden', !hasSize);
 
    recalcItem(itemEl);
}
 
// ── Saat qty / dimensi berubah ────────────────────────────────────────────────
function onFieldChange(input) {
    recalcItem(input.closest('.order-item'));
}
 
// ── Tambah item baru ──────────────────────────────────────────────────────────
function addItem() {
    const container = document.getElementById('order-items');
    const template  = container.querySelector('.order-item').cloneNode(true);
 
    // Update semua name attribute ke index baru
    template.querySelectorAll('[name]').forEach(el => {
        el.name = el.name.replace(/\[\d+\]/, '[' + itemIndex + ']');
    });
 
    // Reset semua nilai
    template.querySelectorAll('input[type="text"], input[type="number"]').forEach(el => {
        el.value = el.name.includes('quantity') ? '1' : '';
    });
    template.querySelectorAll('select').forEach(el => el.selectedIndex = 0);
    template.querySelector('.subtotal-display').textContent = '';
 
    // Sembunyikan size fields di item baru
    const sizeDiv = template.querySelector('.size-fields');
    if (sizeDiv) sizeDiv.classList.add('hidden');
 
    // Pasang event listener ke elemen baru
    const newSelect = template.querySelector('.product-select');
    if (newSelect) newSelect.addEventListener('change', () => onProductChange(newSelect));
 
    template.querySelectorAll('.qty-input, .width-input, .height-input').forEach(el => {
        el.addEventListener('input', () => onFieldChange(el));
    });
 
    // Tombol hapus item
    // Cegah duplikasi tombol hapus dari template
    const existingRemove = template.querySelector('.remove-item-btn');
    if (existingRemove) existingRemove.remove();
 
    const removeBtn = document.createElement('button');
    removeBtn.type      = 'button';
    removeBtn.className = 'remove-item-btn absolute top-2 right-2 w-6 h-6 flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 rounded transition-colors';
    removeBtn.innerHTML = '&times;';
    removeBtn.title     = 'Hapus item ini';
    removeBtn.onclick   = () => {
        template.remove();
        updateGrandTotal();
    };
    template.style.position = 'relative';
    template.appendChild(removeBtn);
 
    container.appendChild(template);
    itemIndex++;
    updateGrandTotal();
}
 
// ── Toggle field alamat delivery ─────────────────────────────────────────────
function toggleDelivery(radio) {
    const field = document.getElementById('delivery-address-field');
    if (field) field.classList.toggle('hidden', radio.value !== 'delivery');
    updateGrandTotal(); // Recalculate saat delivery type berubah
}
 
// ── Tampilkan nama file upload ────────────────────────────────────────────────
function showFileNames(input) {
    const names = Array.from(input.files).map(f => f.name);
    const el    = document.getElementById('file-names');
    if (el) el.textContent = names.length > 0 ? names.join(', ') : '';
}
 
function validateAndShowFiles(input) {
    const errEl  = document.getElementById('file-error');
    const listEl = document.getElementById('file-list');
    if (errEl)  { errEl.classList.add('hidden'); errEl.innerHTML = ''; }
    if (listEl) listEl.innerHTML = '';
 
    const files = Array.from(input.files);
    if (files.length === 0) return;
 
    if (files.length > MAX_FILES_ALLOWED) {
        showFileError('Maksimal ' + MAX_FILES_ALLOWED + ' file per pesanan.', input);
        return;
    }
 
    const errors     = [];
    const validFiles = [];
 
    files.forEach(file => {
        const ext = file.name.split('.').pop().toLowerCase();
 
        if (!ALLOWED_EXTS.includes(ext)) {
            errors.push('"' + file.name + '" — format .' + ext + ' tidak diizinkan');
            return;
        }
        if (file.size > MAX_FILE_SIZE) {
            errors.push('"' + file.name + '" — ukuran ' + (file.size/1024/1024).toFixed(1) + 'MB melebihi 20MB');
            return;
        }
        if (file.size === 0) {
            errors.push('"' + file.name + '" — file kosong');
            return;
        }
        if (/[<>:"/\\|?*]/.test(file.name)) {
            errors.push('"' + file.name + '" — nama file mengandung karakter tidak valid');
            return;
        }
        validFiles.push(file);
    });
 
    if (errors.length > 0) {
        showFileError(errors.join('<br>'), input);
        return;
    }
 
    // Tampilkan daftar file valid
    if (listEl) {
        validFiles.forEach(file => {
            const ext  = file.name.split('.').pop().toLowerCase();
            const kb   = Math.round(file.size / 1024);
            const size = kb > 1024 ? (kb/1024).toFixed(1) + ' MB' : kb + ' KB';
            const icon = ['png','jpg','jpeg','webp'].includes(ext) ? '&#128444;' : '&#128196;';
            const div  = document.createElement('div');
            div.className = 'flex items-center gap-2 text-xs bg-ink-50 border border-ink-100 px-3 py-1.5';
            div.innerHTML =
                '<span>' + icon + '</span>' +
                '<span class="flex-1 truncate font-medium text-ink-800">' + file.name + '</span>' +
                '<span class="text-ink-400">' + size + '</span>' +
                '<span class="text-green-500 font-bold">&#10003;</span>';
            listEl.appendChild(div);
        });
    }
}
 
function showFileError(msg, input) {
    const errEl = document.getElementById('file-error');
    if (errEl) {
        errEl.innerHTML = '<strong>File ditolak:</strong><br>' + msg;
        errEl.classList.remove('hidden');
    }
    if (input) input.value = '';
}

// ── Drag & Drop ───────────────────────────────────────────────────────────────
const dropzone = document.querySelector('.border-dashed');
if (dropzone) {
    ['dragover', 'dragenter'].forEach(ev =>
        dropzone.addEventListener(ev, e => {
            e.preventDefault();
            dropzone.classList.add('border-orange-400', 'bg-orange-50');
        })
    );
    ['dragleave', 'drop'].forEach(ev =>
        dropzone.addEventListener(ev, () =>
            dropzone.classList.remove('border-orange-400', 'bg-orange-50')
        )
    );
    dropzone.addEventListener('drop', e => {
        e.preventDefault();
        const fi = document.getElementById('design-files');
        if (fi) {
            fi.files = e.dataTransfer.files;
            showFileNames(fi);
        }
    });
}
 
// ── Inisialisasi saat halaman load ────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    // Pasang event listener ke semua item yang sudah ada (item pertama)
    document.querySelectorAll('.order-item').forEach(itemEl => {
        const select = itemEl.querySelector('.product-select');
        if (select) {
            select.addEventListener('change', () => onProductChange(select));
            // Trigger onProductChange jika ada produk yang sudah terpilih
            // (misalnya dari request('product') atau old())
            if (select.value) onProductChange(select);
        }
 
        itemEl.querySelectorAll('.qty-input, .width-input, .height-input').forEach(el => {
            el.addEventListener('input', () => onFieldChange(el));
        });
    });
 
    // Hitung grand total awal
    updateGrandTotal();
});
</script>
@endpush