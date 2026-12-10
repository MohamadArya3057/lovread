@if (session('sukses'))
    <div class="max-w-6xl mx-auto px-4 mt-4 w-full">
        <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 px-4 py-3 text-sm flex items-center gap-2">
            <span>✅</span> {{ session('sukses') }}
        </div>
    </div>
@endif

@if (isset($errors) && $errors->any() && empty(trim($__env->yieldContent('tanpa-nav'))))
    <div class="max-w-6xl mx-auto px-4 mt-4 w-full">
        <div class="rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <p class="font-bold mb-1">Data belum valid:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
