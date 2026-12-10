<div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="open = false">
    <div class="absolute inset-0 bg-ink/60" @click="open = false"></div>

    <div class="relative bg-white rounded-3xl w-full max-w-lg max-h-[92vh] overflow-y-auto p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display text-2xl font-bold" x-text="mode === 'tambah' ? 'Tambah Buku' : 'Edit Buku'"></h2>
            <button type="button" @click="open = false" class="text-2xl text-ink/50 hover:text-ink">×</button>
        </div>

        <form method="POST" :action="action" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" :value="mode === 'ubah' ? 'PUT' : 'POST'">

            <div>
                <label class="block text-sm font-medium mb-1">Nama Buku</label>
                <input name="judul" x-model="form.judul" required maxlength="120" class="w-full rounded-xl border border-ink/15 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-wine/40">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Penulis</label>
                    <input name="penulis" x-model="form.penulis" required maxlength="80" class="w-full rounded-xl border border-ink/15 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-wine/40">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tahun Terbit</label>
                    <input name="tahun" x-model="form.tahun" type="number" required min="1000" max="{{ date('Y') }}" class="w-full rounded-xl border border-ink/15 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-wine/40">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <input name="kategori" x-model="form.kategori" list="daftar-kategori" required maxlength="40" class="w-full rounded-xl border border-ink/15 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-wine/40">
                    <datalist id="daftar-kategori">
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Stok</label>
                    <input name="stok" x-model="form.stok" type="number" required min="0" max="999" class="w-full rounded-xl border border-ink/15 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-wine/40">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Gambar Sampul</label>
                <div class="flex gap-4 items-start">
                    <div class="w-20 shrink-0 aspect-[2/3] rounded-lg bg-blush overflow-hidden grid place-items-center text-ink/30 text-xs text-center">
                        <template x-if="preview"><img :src="preview" class="w-full h-full object-cover" alt="Pratinjau"></template>
                        <template x-if="!preview"><span>Belum ada</span></template>
                    </div>
                    <div class="flex-1 space-y-2">
                        <input x-ref="file" type="file" name="file" accept="image/*" @change="pilihFile($event)" class="block w-full text-sm file:mr-3 file:rounded-full file:border-0 file:bg-wine file:text-white file:px-4 file:py-1.5">
                        <p class="text-xs text-ink/50">atau tempel link gambar:</p>
                        <input name="link" x-model="form.link" @change="pratinjauLink()" type="url" placeholder="https://…" class="w-full rounded-xl border border-ink/15 px-3 py-2 text-sm">
                        <p class="text-xs text-ink/50" x-show="mode === 'ubah'">Kosongkan jika tidak ingin mengganti gambar.</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" @click="open = false" class="flex-1 border border-ink/20 rounded-xl py-2.5 hover:bg-blush">Batal</button>
                <button type="submit" class="flex-1 bg-wine text-white font-bold rounded-xl py-2.5 hover:bg-wine/90" x-text="mode === 'tambah' ? 'Simpan' : 'Perbarui'"></button>
            </div>
        </form>
    </div>
</div>
