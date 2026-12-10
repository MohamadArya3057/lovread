@extends('layouts.app')

@section('title', 'Pengelolaan Buku')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8" x-data="formBuku()">

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-display text-3xl font-bold">Pengelolaan Buku</h1>
            <p class="text-ink/60 text-sm">{{ count($books) }} buku ditampilkan</p>
        </div>
        <button @click="tambah()" class="bg-wine text-white font-bold rounded-full px-6 py-3 hover:bg-wine/90 transition shadow">＋ Tambah Buku</button>
    </div>

    {{-- Pencarian & Sorting --}}
    <form method="GET" action="{{ route('pengelolaan') }}" class="bg-white border border-ink/10 rounded-2xl p-4 mb-8 grid gap-3 md:grid-cols-[1fr_auto_auto_auto]">
        <input type="hidden" name="username" value="{{ $username }}">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul, penulis, kategori…"
               class="rounded-xl border border-ink/15 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-wine/40">
        <select name="sort" onchange="this.form.submit()" class="rounded-xl border border-ink/15 px-3 py-2.5 bg-white">
            @foreach (['judul' => 'Judul', 'penulis' => 'Penulis', 'tahun' => 'Tahun Terbit', 'kategori' => 'Kategori', 'stok' => 'Stok'] as $val => $label)
                <option value="{{ $val }}" @selected($sort === $val)>Urutkan: {{ $label }}</option>
            @endforeach
        </select>
        <select name="dir" onchange="this.form.submit()" class="rounded-xl border border-ink/15 px-3 py-2.5 bg-white">
            <option value="asc" @selected($dir === 'asc')>A → Z / Kecil → Besar</option>
            <option value="desc" @selected($dir === 'desc')>Z → A / Besar → Kecil</option>
        </select>
        <button class="bg-ink text-white rounded-xl px-5 py-2.5 hover:bg-ink/85">Cari</button>
    </form>

    {{-- Daftar buku --}}
    @forelse ($books as $b)
        @if ($loop->first)
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @endif

        <article class="bg-white border border-ink/10 rounded-2xl p-4 flex gap-4 shadow-sm">
            <div class="w-24 shrink-0 aspect-[2/3] rounded-lg overflow-hidden bg-blush shadow">
                @if ($b['gambar_url'])
                    <img src="{{ $b['gambar_url'] }}" alt="{{ $b['judul'] }}" class="w-full h-full object-cover"
                         onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'w-full h-full grid place-items-center text-4xl font-display text-wine',textContent:'{{ strtoupper(substr($b['judul'], 0, 1)) }}'}))">
                @else
                    <div class="w-full h-full grid place-items-center text-4xl font-display text-wine">{{ strtoupper(substr($b['judul'], 0, 1)) }}</div>
                @endif
            </div>

            <div class="flex flex-col min-w-0 flex-1">
                <span class="self-start text-xs bg-blush text-wine rounded-full px-2.5 py-0.5 font-medium">{{ $b['kategori'] }}</span>
                <h3 class="font-bold leading-tight mt-2">{{ $b['judul'] }}</h3>
                <p class="text-sm text-ink/60">{{ $b['penulis'] }} · {{ $b['tahun'] }}</p>
                <p class="text-sm mt-1">Stok: <span class="font-bold {{ $b['stok'] == 0 ? 'text-red-600' : 'text-wine' }}">{{ $b['stok'] }}</span></p>

                <div class="mt-auto pt-3 flex gap-2">
                    <button type="button"
                            @click="ubah({{ Js::from($b + ['update_url' => route('pengelolaan.update', ['id' => $b['id'], 'username' => $username])]) }})"
                            class="flex-1 text-sm border border-wine text-wine rounded-lg py-1.5 hover:bg-wine hover:text-white transition">Edit</button>

                    <form method="POST" action="{{ route('pengelolaan.destroy', ['id' => $b['id'], 'username' => $username]) }}"
                          onsubmit="return confirm('Hapus buku &quot;{{ addslashes($b['judul']) }}&quot;?')" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button class="w-full text-sm bg-red-50 text-red-700 rounded-lg py-1.5 hover:bg-red-600 hover:text-white transition">Hapus</button>
                    </form>
                </div>
            </div>
        </article>

        @if ($loop->last)
            </div>
        @endif
    @empty
        <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-ink/20">
            <p class="text-5xl mb-3">📭</p>
            <p class="font-bold">Tidak ada buku ditemukan</p>
            <p class="text-sm text-ink/60">Coba kata kunci lain atau tambahkan buku baru.</p>
        </div>
    @endforelse

    <form method="POST" action="{{ route('pengelolaan.reset', ['username' => $username]) }}" class="mt-10 text-center"
          onsubmit="return confirm('Kembalikan semua data ke kondisi awal?')">
        @csrf
        <button class="text-sm text-ink/50 hover:text-wine underline">Reset data ke awal</button>
    </form>

    @include('partials.modal-buku')
</div>
@endsection

@push('scripts')
<script>
    function formBuku() {
        const kosong = { judul: '', penulis: '', tahun: '', kategori: '', stok: 1, link: '' };
        return {
            open: false,
            mode: 'tambah',
            action: '',
            form: { ...kosong },
            preview: null,

            tambah() {
                this.mode = 'tambah';
                this.action = @js(route('pengelolaan.store', ['username' => $username]));
                this.form = { ...kosong };
                this.preview = null;
                this.$refs.file && (this.$refs.file.value = '');
                this.open = true;
            },
            ubah(b) {
                this.mode = 'ubah';
                this.action = b.update_url;
                this.form = { judul: b.judul, penulis: b.penulis, tahun: b.tahun, kategori: b.kategori, stok: b.stok, link: '' };
                this.preview = b.gambar_url;
                this.$refs.file && (this.$refs.file.value = '');
                this.open = true;
            },
            pilihFile(e) {
                const f = e.target.files[0];
                if (f) this.preview = URL.createObjectURL(f);
            },
            pratinjauLink() {
                if (this.form.link) this.preview = this.form.link;
            }
        };
    }
</script>
@endpush
