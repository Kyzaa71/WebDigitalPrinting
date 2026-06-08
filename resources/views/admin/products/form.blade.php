{{-- Partial form produk -- digunakan oleh create.blade.php dan edit.blade.php --}}

@php $product = $product ?? null; @endphp

<div>
    <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">
        Nama Produk <span class="text-red-500">*</span>
    </label>
    <input type="text" name="name" value="{{ old('name', $product?->name) }}"
           class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900
                  @error('name') border-red-400 @enderror"
           required>
    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">
            Kategori <span class="text-red-500">*</span>
        </label>
        <select name="category"
                class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 bg-white
                       @error('category') border-red-400 @enderror"
                required>
            @foreach([
                'banner','spanduk','brosur','kartu_nama','sticker',
                'undangan','kalender','polo_shirt','x_banner','roll_up','nota','lainnya'
            ] as $cat)
            <option value="{{ $cat }}" {{ old('category', $product?->category) === $cat ? 'selected' : '' }}>
                {{ str_replace('_', ' ', ucfirst($cat)) }}
            </option>
            @endforeach
        </select>
        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">
            Satuan <span class="text-red-500">*</span>
        </label>
        <select name="unit"
                class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900 bg-white">
            @foreach(['lembar','pcs','meter','roll','set'] as $unit)
            <option value="{{ $unit }}" {{ old('unit', $product?->unit) === $unit ? 'selected' : '' }}>
                {{ $unit }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">
            Harga (Rp) <span class="text-red-500">*</span>
        </label>
        <input type="number" name="price" value="{{ old('price', $product?->price) }}"
               min="0" step="100"
               class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900
                      @error('price') border-red-400 @enderror"
               required>
        @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">
            Min. Order <span class="text-red-500">*</span>
        </label>
        <input type="number" name="min_order" value="{{ old('min_order', $product?->min_order ?? 1) }}"
               min="1"
               class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900"
               required>
    </div>
</div>

<div>
    <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">Deskripsi</label>
    <textarea name="description" rows="3"
              class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900">{{ old('description', $product?->description) }}</textarea>
</div>

<div>
    <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">
        Catatan untuk Customer
    </label>
    <input type="text" name="notes" value="{{ old('notes', $product?->notes) }}"
           placeholder="cth: Harga per m2, minimal 100 pcs, dll."
           class="w-full border border-ink-200 px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
</div>

<div>
    <label class="block text-xs font-medium text-ink-600 uppercase tracking-wide mb-1.5">
        Gambar Produk
    </label>

    {{-- Preview gambar lama / default --}}
    <div class="mb-2">
        <img id="image-preview"
             src="{{ $product?->image ? Storage::url($product->image) : '#' }}"
             class="w-32 h-32 object-contain border border-ink-100 bg-gray-50 p-1 {{ $product?->image ? '' : 'hidden' }}">
    </div>

    {{-- Input upload --}}
    <input type="file" name="image"
           accept="image/jpg,image/jpeg,image/png,image/webp"
           onchange="previewImage(event)"
           class="w-full text-sm text-ink-500">

    <p class="text-xs text-ink-400 mt-1">JPG, PNG, WEBP. Maks. 2MB.</p>
</div>

<div class="flex items-center gap-3">
    <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="is_available" value="1"
               {{ old('is_available', $product?->is_available ?? true) ? 'checked' : '' }}>
        <span class="text-sm text-ink-700">Produk tersedia untuk dipesan</span>
    </label>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('image-preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>