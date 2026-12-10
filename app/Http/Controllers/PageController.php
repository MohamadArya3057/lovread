<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /* ---------- Data & helper (tanpa database, disimpan di session) ---------- */

    private function dataAwal(): array
    {
        return [
            ['id' => 1, 'judul' => 'Laskar Pelangi',  'penulis' => 'Andrea Hirata',      'tahun' => 2005, 'kategori' => 'Novel',            'stok' => 5, 'gambar' => 'images/covers/1.svg'],
            ['id' => 2, 'judul' => 'Bumi Manusia',    'penulis' => 'Pramoedya A. Toer',  'tahun' => 1980, 'kategori' => 'Sastra',           'stok' => 3, 'gambar' => 'images/covers/2.svg'],
            ['id' => 3, 'judul' => 'Filosofi Teras',  'penulis' => 'Henry Manampiring',  'tahun' => 2018, 'kategori' => 'Pengembangan Diri', 'stok' => 4, 'gambar' => 'images/covers/3.svg'],
            ['id' => 4, 'judul' => 'Atomic Habits',   'penulis' => 'James Clear',        'tahun' => 2018, 'kategori' => 'Pengembangan Diri', 'stok' => 6, 'gambar' => 'images/covers/4.svg'],
            ['id' => 5, 'judul' => 'Sapiens',         'penulis' => 'Yuval Noah Harari',  'tahun' => 2011, 'kategori' => 'Sejarah',          'stok' => 2, 'gambar' => 'images/covers/5.svg'],
            ['id' => 6, 'judul' => 'Dunia Sophie',    'penulis' => 'Jostein Gaarder',    'tahun' => 1991, 'kategori' => 'Filsafat',         'stok' => 3, 'gambar' => 'images/covers/6.svg'],
        ];
    }

    private function ambilBuku(): array
    {
        if (!session()->has('books')) {
            session(['books' => $this->dataAwal()]);
        }
        return session('books');
    }

    private function simpanBuku(array $books): void
    {
        session(['books' => array_values($books)]);
    }

    private function username(Request $request): string
    {
        return trim($request->input('username', '')) ?: 'Pustakawan';
    }

    private function tambahUrlGambar(array $buku): array
    {
        $g = $buku['gambar'] ?? '';
        $buku['gambar_url'] = $g === ''
            ? null
            : (Str::startsWith($g, ['http://', 'https://']) ? $g : asset($g));
        return $buku;
    }

    private function hapusFileUpload(?string $gambar): void
    {
        if ($gambar && Str::startsWith($gambar, 'uploads/')) {
            @unlink(public_path($gambar));
        }
    }

    private function aturanValidasi(): array
    {
        return [
            'judul'    => 'required|string|max:120',
            'penulis'  => 'required|string|max:80',
            'tahun'    => 'required|integer|min:1000|max:' . date('Y'),
            'kategori' => 'required|string|max:40',
            'stok'     => 'required|integer|min:0|max:999',
            'file'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'link'     => 'nullable|url|max:500',
        ];
    }

    /* ---------- Halaman ---------- */

    public function login()
    {
        $covers = collect($this->dataAwal())->take(3)->map(fn ($b) => $this->tambahUrlGambar($b))->all();
        return view('login', compact('covers'));
    }

    public function prosesLogin(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|min:3|max:30',
            'password' => 'required|string|min:4',
        ]);

        // Simulasi login: username dikirim ke halaman lain lewat request parameter
        return redirect()->route('dashboard', ['username' => $data['username']]);
    }

    public function logout()
    {
        return redirect()->route('login');
    }

    public function dashboard(Request $request)
    {
        $username = $this->username($request);
        $books = collect($this->ambilBuku());

        $stats = [
            ['label' => 'Judul Buku',       'nilai' => $books->count(),                    'ikon' => '📚'],
            ['label' => 'Total Eksemplar',  'nilai' => $books->sum('stok'),                'ikon' => '📦'],
            ['label' => 'Kategori',         'nilai' => $books->pluck('kategori')->unique()->count(), 'ikon' => '🏷️'],
            ['label' => 'Stok Habis',       'nilai' => $books->where('stok', 0)->count(),  'ikon' => '⚠️'],
        ];

        $terbaru = $books->reverse()->take(4)->map(fn ($b) => $this->tambahUrlGambar($b))->values()->all();

        return view('dashboard', compact('username', 'stats', 'terbaru'));
    }

    public function profile(Request $request)
    {
        $username = $this->username($request);
        $books = collect($this->ambilBuku());

        $detail = [
            ['label' => 'Username',        'nilai' => $username],
            ['label' => 'Peran',           'nilai' => 'Pustakawan (Admin)'],
            ['label' => 'Perpustakaan',    'nilai' => 'LovRead Library'],
            ['label' => 'Buku Dikelola',   'nilai' => $books->count() . ' judul'],
            ['label' => 'Total Eksemplar', 'nilai' => $books->sum('stok')],
        ];

        return view('profile', compact('username', 'detail'));
    }

    public function pengelolaan(Request $request)
    {
        $username = $this->username($request);

        $sort = in_array($request->query('sort'), ['judul', 'penulis', 'tahun', 'kategori', 'stok'])
            ? $request->query('sort') : 'judul';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        $q = trim($request->query('q', ''));

        $books = collect($this->ambilBuku());

        if ($q !== '') {
            $books = $books->filter(fn ($b) =>
                Str::contains(Str::lower($b['judul'] . ' ' . $b['penulis'] . ' ' . $b['kategori']), Str::lower($q))
            );
        }

        $books = $books
            ->sortBy(fn ($b) => is_string($b[$sort]) ? Str::lower($b[$sort]) : $b[$sort], SORT_REGULAR, $dir === 'desc')
            ->map(fn ($b) => $this->tambahUrlGambar($b))
            ->values()
            ->all();

        $kategoriList = collect($this->ambilBuku())->pluck('kategori')->unique()->sort()->values()->all();

        return view('pengelolaan', compact('username', 'books', 'sort', 'dir', 'q', 'kategoriList'));
    }

    /* ---------- Tambah / Ubah / Hapus ---------- */

    public function store(Request $request)
    {
        $data = $request->validate($this->aturanValidasi());
        $books = $this->ambilBuku();

        $gambar = '';
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $nama = Str::random(12) . '.' . $file->extension();
            $file->move(public_path('uploads'), $nama);
            $gambar = 'uploads/' . $nama;
        } elseif (!empty($data['link'])) {
            $gambar = $data['link'];
        }

        $books[] = [
            'id'       => (collect($books)->max('id') ?? 0) + 1,
            'judul'    => $data['judul'],
            'penulis'  => $data['penulis'],
            'tahun'    => (int) $data['tahun'],
            'kategori' => $data['kategori'],
            'stok'     => (int) $data['stok'],
            'gambar'   => $gambar,
        ];

        $this->simpanBuku($books);
        return back()->with('sukses', 'Buku "' . $data['judul'] . '" berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate($this->aturanValidasi());
        $books = $this->ambilBuku();

        $index = collect($books)->search(fn ($b) => $b['id'] == $id);
        abort_if($index === false, 404);

        $gambar = $books[$index]['gambar'];
        if ($request->hasFile('file')) {
            $this->hapusFileUpload($gambar);
            $file = $request->file('file');
            $nama = Str::random(12) . '.' . $file->extension();
            $file->move(public_path('uploads'), $nama);
            $gambar = 'uploads/' . $nama;
        } elseif (!empty($data['link'])) {
            $this->hapusFileUpload($gambar);
            $gambar = $data['link'];
        }

        $books[$index] = [
            'id'       => $books[$index]['id'],
            'judul'    => $data['judul'],
            'penulis'  => $data['penulis'],
            'tahun'    => (int) $data['tahun'],
            'kategori' => $data['kategori'],
            'stok'     => (int) $data['stok'],
            'gambar'   => $gambar,
        ];

        $this->simpanBuku($books);
        return back()->with('sukses', 'Buku "' . $data['judul'] . '" berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $books = $this->ambilBuku();
        $index = collect($books)->search(fn ($b) => $b['id'] == $id);
        abort_if($index === false, 404);

        $judul = $books[$index]['judul'];
        $this->hapusFileUpload($books[$index]['gambar']);
        unset($books[$index]);

        $this->simpanBuku($books);
        return back()->with('sukses', 'Buku "' . $judul . '" berhasil dihapus.');
    }

    public function reset()
    {
        session()->forget('books');
        return back()->with('sukses', 'Data dikembalikan ke kondisi awal.');
    }
}
