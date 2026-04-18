@extends('layouts.dashboard')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('page-description', 'Tambahkan buku baru ke koleksi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('pustakawan.books.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-700">
                            Judul Buku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm @error('title') border-red-500 @enderror"
                               value="{{ old('title') }}" placeholder="Masukkan judul buku">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700">
                            Penulis <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="author" id="author" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm @error('author') border-red-500 @enderror"
                               value="{{ old('author') }}" placeholder="Nama penulis">
                        @error('author')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="isbn" class="block text-sm font-medium text-gray-700">
                            ISBN <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="isbn" id="isbn" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm @error('isbn') border-red-500 @enderror"
                               value="{{ old('isbn') }}" placeholder="ISBN buku">
                        @error('isbn')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Kategori (pilih satu atau lebih)
                        </label>
                        <div id="category-options" class="mt-2 flex flex-wrap gap-2">
                            <!-- option chips will be rendered here -->
                        </div>
                        <div class="mt-2 flex items-center gap-2">
                            <input id="category-custom-input" type="text" placeholder="Tambah kategori kustom" class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500" />
                            <button type="button" id="category-add-btn" class="px-3 py-2 bg-primary-600 text-white rounded-md text-sm hover:bg-primary-700">Tambah</button>
                        </div>
                        <input type="hidden" name="category" id="category-hidden" value="{{ old('category') }}" />
                        <p class="mt-1 text-xs text-gray-500">Klik untuk memilih/menonaktifkan. Tersimpan sebagai daftar dipisah koma.</p>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stock" id="stock" required min="0"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm @error('stock') border-red-500 @enderror"
                               value="{{ old('stock') }}" placeholder="Jumlah stok">
                        @error('stock')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="publication_year" class="block text-sm font-medium text-gray-700">
                            Tahun Terbit
                        </label>
                        <input type="number" name="publication_year" id="publication_year" min="1900" max="{{ date('Y') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm @error('publication_year') border-red-500 @enderror"
                               value="{{ old('publication_year') }}" placeholder="Tahun terbit">
                        @error('publication_year')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="publisher" class="block text-sm font-medium text-gray-700">
                            Penerbit
                        </label>
                        <input type="text" name="publisher" id="publisher"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm @error('publisher') border-red-500 @enderror"
                               value="{{ old('publisher') }}" placeholder="Nama penerbit">
                        @error('publisher')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">
                        Deskripsi
                    </label>
                    <textarea name="description" id="description" rows="4"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm @error('description') border-red-500 @enderror"
                              placeholder="Deskripsi singkat tentang buku">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cover" class="block text-sm font-medium text-gray-700">
                        Sampul Buku (opsional)
                    </label>
                    <input type="file" name="cover" id="cover" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-700" />
                    @error('cover')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('pustakawan.books.index') }}"
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
// Selectable tag chips for categories; stores as comma-separated string in hidden input
(function() {
  const hidden = document.getElementById('category-hidden');
  const container = document.getElementById('category-options');
  const options = ['Fiksi','Non-Fiksi','Pendidikan','Teknologi','Sejarah','Sains','Seni', 'Psikologi', 'Drama', 'Komik', 'Biografi', 'Horor', 'Misteri', 'Romantis', 'Thriller','Motivasi', 'Agama', 'Ilmiah', 'Kamus', 'Lainnya'];
  const addBtn = document.getElementById('category-add-btn');
  const customInput = document.getElementById('category-custom-input');

  function getSelected() {
    const val = (hidden.value || '').trim();
    if (!val) return [];
    return val.split(',').map(s => s.trim()).filter(Boolean);
  }
  function setSelected(tags) {
    hidden.value = tags.join(', ');
    render();
  }
  function toggle(tag){
    const cur = getSelected();
    const idx = cur.findIndex(t => t.toLowerCase() === tag.toLowerCase());
    if (idx >= 0) { cur.splice(idx,1); } else { cur.push(tag); }
    setSelected(cur);
  }
  function render(){
    container.innerHTML = '';
    const selected = getSelected().map(t => t.toLowerCase());
    options.forEach(opt => {
      const active = selected.includes(opt.toLowerCase());
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = opt;
      btn.className = 'px-3 py-1 rounded-full text-xs border ' + (active ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50');
      btn.onclick = () => toggle(opt);
      container.appendChild(btn);
    });
  }
  render();

  function addCustomTag(val){
    const tag = (val || '').trim();
    if (!tag) return;
    const cur = getSelected();
    if (!cur.some(t => t.toLowerCase() === tag.toLowerCase())) {
      cur.push(tag);
      setSelected(cur);
    }
    customInput.value = '';
  }
  addBtn.addEventListener('click', function(){ addCustomTag(customInput.value); });
  customInput.addEventListener('keydown', function(e){
    if (e.key === 'Enter') { e.preventDefault(); addCustomTag(customInput.value); }
  });
})();
</script>
@endsection

