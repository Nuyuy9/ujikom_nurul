<x-app-layout>

<x-slot name="header">
    <h2 class="text-3xl font-bold text-center 
    bg-gradient-to-r from-pink-500 via-rose-400 to-purple-500 
    bg-clip-text text-transparent">
        🌸 Papan Kerja Karyawan
    </h2>
</x-slot>

<div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-purple-50 py-10">

<div class="max-w-7xl mx-auto px-6">

{{-- ================= GREETING ================= --}}
<div class="mb-8 text-center">
    <p class="text-gray-400 text-sm">Selamat bekerja 🌷</p>
    <h3 class="text-2xl font-bold text-gray-700">
        {{ auth()->user()->name }}
    </h3>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">

{{-- ================= OPEN ================= --}}
<div class="bg-white/70 backdrop-blur-md p-4 rounded-3xl shadow-lg border border-pink-200 flex flex-col">
<h3 class="text-center font-bold mb-4 text-pink-500">🌸 Tugas Baru</h3>

@forelse($open as $item)

<div class="bg-white p-4 rounded-2xl mb-4 shadow border-l-4 border-pink-400">

    <p class="font-semibold text-gray-800 text-lg">💐 {{ $item->tugas }}</p>

    <p class="text-xs text-gray-400 mt-1">
        ⏰ {{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('d M Y') }}
    </p>

    <span class="mt-2 inline-block text-xs bg-pink-100 text-pink-500 px-2 py-1 rounded-full">
        OPEN
    </span>

    @if($item->file)
    <div class="mt-2 flex gap-3">

        <button onclick="openPreview('{{ asset('storage/'.$item->file) }}')"
            class="text-xs text-blue-500 underline">
            📎 Lihat File
        </button>

        <a href="{{ asset('storage/'.$item->file) }}" download
            class="text-xs text-green-600 underline">
            ⬇ Download
        </a>

    </div>
    @endif

    <div class="mt-3 text-right">
        <form action="{{ route('karyawan.updateStatus', $item->id) }}" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="in_progress">

            <button class="text-xs bg-blue-400 hover:bg-blue-500 text-white px-3 py-1 rounded-full">
                ▶ Mulai
            </button>
        </form>
    </div>

</div>

@empty
<p class="text-center text-sm text-gray-400">Tidak ada tugas</p>
@endforelse

</div>

{{-- ================= IN PROGRESS ================= --}}
<div class="bg-white/70 backdrop-blur-md p-4 rounded-3xl shadow-lg border border-yellow-200 flex flex-col">
<h3 class="text-center font-bold mb-4 text-yellow-600">🌼 Sedang Dikerjakan</h3>

@forelse($in_progress as $item)

<div class="bg-white p-4 rounded-2xl mb-4 shadow border-l-4 border-yellow-400">

    <p class="font-semibold text-gray-800 text-lg">💐 {{ $item->tugas }}</p>

    <p class="text-xs text-gray-400 mt-1">
        ⏰ {{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('d M Y') }}
    </p>

         @php
        $isLate = $item->status !== 'done' && \Carbon\Carbon::parse($item->deadline)->isPast();
    @endphp

    @if($isLate)
        <p class="text-xs text-red-500 font-bold mt-1">
            ⛔ TERLAMBAT
        </p>
    @endif

    @if($item->file)
    <div class="mt-2">

        <button onclick="openPreview('{{ asset('storage/'.$item->file) }}')"
            class="text-xs text-indigo-500 underline">
            📎 Lihat File
        </button>

        <a href="{{ asset('storage/'.$item->file) }}" download
            class="text-xs text-green-600 underline">
            ⬇ Download
        </a>

    </div>
    @endif

    @if($item->user_file)
    <div class="mt-2">
        <button onclick="openPreview('{{ asset('storage/'.$item->user_file) }}')"
            class="text-xs text-indigo-500 underline">
            👁 Hasil Kerja
        </button>
    </div>
    @endif

    <form action="{{ route('karyawan.upload', $item->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
        @csrf @method('PUT')

        <input type="file" name="user_file" class="text-xs mb-1">

        <button class="text-xs bg-purple-500 hover:bg-purple-600 text-white px-2 py-1 rounded">
            📤 Upload Hasil
        </button>
    </form>

    <div class="mt-3 text-right">
        <form action="{{ route('karyawan.updateStatus', $item->id) }}" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="done">

            <button class="text-xs bg-green-400 hover:bg-green-500 text-white px-3 py-1 rounded-full">
                ✔ Selesai
            </button>
        </form>
    </div>

</div>

@empty
<p class="text-center text-sm text-gray-400">Tidak ada tugas</p>
@endforelse

</div>

{{-- ================= DONE ================= --}}
<div class="bg-white/70 backdrop-blur-md p-4 rounded-3xl shadow-lg border border-green-200 flex flex-col">
<h3 class="text-center font-bold mb-4 text-green-600">🌹 Selesai</h3>

@forelse($done as $item)

<div class="bg-white p-4 rounded-2xl mb-4 shadow border-l-4 border-green-400">

    <p class="font-semibold text-gray-800 text-lg">💐 {{ $item->tugas }}</p>

    <p class="text-xs text-gray-400 mt-1">
        ⏰ {{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('d M Y') }}
    </p>

    <span class="mt-2 inline-block text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full">
        SELESAI
    </span>

    @if($item->user_file)
    <div class="mt-2">
        <button onclick="openPreview('{{ asset('storage/'.$item->user_file) }}')"
            class="text-xs text-indigo-500 underline">
            👁 Hasil Kerja
        </button>
    </div>
    @endif

</div>

@empty
<p class="text-center text-sm text-gray-400">Belum ada</p>
@endforelse

</div>

</div>
</div>
</div>

{{-- ================= LIGHTBOX PREVIEW ================= --}}
<div id="previewBox"
     class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50">

    <div class="relative max-w-5xl max-h-[90vh]">

        <button onclick="closePreview()"
            class="absolute -top-10 right-0 text-white text-2xl">
            ✖
        </button>

        <img id="previewImage" class="hidden max-h-[85vh] rounded-lg shadow-lg">

        <iframe id="previewPdf" class="hidden w-[80vw] h-[85vh] bg-white rounded-lg"></iframe>

    </div>
</div>

<script>
function openPreview(url) {

    const img = document.getElementById('previewImage');
    const pdf = document.getElementById('previewPdf');

    img.classList.add('hidden');
    pdf.classList.add('hidden');

    if (url.toLowerCase().includes('.pdf')) {
        pdf.src = url;
        pdf.classList.remove('hidden');
    } else {
        img.src = url;
        img.classList.remove('hidden');
    }

    document.getElementById('previewBox').classList.remove('hidden');
}

function closePreview() {
    document.getElementById('previewBox').classList.add('hidden');
    document.getElementById('previewImage').src = '';
    document.getElementById('previewPdf').src = '';
}
</script>

</x-app-layout>