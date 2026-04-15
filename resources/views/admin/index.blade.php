<x-app-layout>

<x-slot name="header">
    <h2 class="text-3xl font-bold text-center 
    bg-gradient-to-r from-pink-500 via-rose-400 to-purple-500 
    bg-clip-text text-transparent">
        🌸 Dashboard Admin Toko Bunga
    </h2>
</x-slot>

<div class="min-h-screen bg-gradient-to-br from-pink-50 via-rose-50 to-purple-100 py-10">

<div class="max-w-7xl mx-auto px-6">

{{-- STATISTIK --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

    <div class="bg-white p-4 rounded-2xl shadow text-center">
        <p class="text-sm text-gray-400">Total Pesanan</p>
        <h2 class="text-2xl font-bold text-pink-500">{{ $total }}</h2>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow text-center">
        <p class="text-sm text-gray-400">Open</p>
        <h2 class="text-2xl font-bold text-pink-400">{{ $totalOpen }}</h2>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow text-center">
        <p class="text-sm text-gray-400">In Progress</p>
        <h2 class="text-2xl font-bold text-yellow-400">{{ $totalIn_Progress }}</h2>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow text-center">
        <p class="text-sm text-gray-400">Done</p>
        <h2 class="text-2xl font-bold text-green-500">{{ $totalDone }}</h2>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow text-center">
    <p class="text-sm text-gray-400">Terlambat</p>
    <h2 class="text-2xl font-bold text-red-500">
        {{ $totalLate ?? 0 }}
    </h2>
</div>

<div class="bg-white p-4 rounded-2xl shadow text-center">
    <p class="text-sm text-gray-400">Admin Aktif</p>
    <h2 class="text-2xl font-bold text-purple-500">
        {{ $adminActive }}
    </h2>
</div>

<div class="bg-white p-4 rounded-2xl shadow text-center">
    <p class="text-sm text-gray-400">User Aktif</p>
    <h2 class="text-2xl font-bold text-blue-500">
        {{ $userActive }}
    </h2>
</div>

</div>

{{-- BUTTON --}}
<div class="flex justify-end mb-6">
    <button type="button" onclick="openTambah()"
        class="px-6 py-2 rounded-full bg-gradient-to-r from-pink-400 to-purple-400 text-white shadow-lg hover:scale-105 transition">
        🌷 Tambah Pesanan
    </button>
</div>

{{-- KANBAN --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

@foreach(['open'=>'pink','in_progress'=>'yellow','done'=>'green'] as $status => $color)

<div class="bg-white/60 backdrop-blur-xl rounded-3xl shadow-lg p-4">

    <h3 class="text-center font-bold mb-4 uppercase text-{{ $color }}-500">
        {{ $status }}
    </h3>

    @forelse($$status as $order)

    <div class="bg-white rounded-2xl p-4 mb-4 shadow border-l-4 border-{{ $color }}-400">

        <p class="text-xs text-gray-400">
            👤 {{ $order->user->name }}
        </p>

        <p class="font-semibold text-gray-800">
            💐 {{ $order->tugas }}
        </p>

        <p class="text-xs text-gray-400">
            ⏰ {{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}
        </p>

        @php
            $isLate = $order->status !== 'done' && \Carbon\Carbon::parse($order->deadline)->isPast();
        @endphp

        @if($status == 'in_progress' && $isLate)
            <p class="text-xs text-red-500 font-bold mt-1">
                ⛔ TERLAMBAT
            </p>
        @endif

        @if($order->file)
        <div class="mt-2 flex gap-3">
            <button type="button"
                onclick="openPreview('{{ asset('storage/'.$order->file) }}')"
                class="text-xs text-blue-500 underline">
                📎 Lihat File
            </button>
        </div>
        @endif

        <div class="flex justify-end gap-2 mt-3">

            @if($status !== 'done' && !\Carbon\Carbon::parse($order->deadline)->isPast())
            <button type="button"
            onclick="openEdit(this)"
            data-id="{{ $order->id }}"
            data-user="{{ $order->user_id }}"
            data-tugas="{{ $order->tugas }}"
            data-deadline="{{ $order->deadline }}"
            class="px-3 py-1 text-xs bg-yellow-400 text-white rounded-full">
            Edit
        </button>
            @endif

            <form id="deleteForm{{ $order->id }}" action="{{ route('admin.delete',$order->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="button"
                    onclick="confirmDelete({{ $order->id }})"
                    class="px-3 py-1 text-xs bg-red-400 text-white rounded-full">
                    Hapus
                </button>
            </form>

        </div>

    </div>

    @empty
    <p class="text-center text-sm text-gray-400">Tidak ada data</p>
    @endforelse

</div>

@endforeach

</div>
</div>
</div>

{{-- MODAL EDIT --}}
<div id="modalEdit"
     class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-6 relative animate-fade-in">

        {{-- CLOSE BUTTON --}}
        <button type="button"
                onclick="closeEdit()"
                class="absolute top-3 right-4 text-gray-400 hover:text-red-500 text-xl">
            ✖
        </button>

        {{-- TITLE --}}
        <h2 class="text-xl font-bold text-center text-yellow-500 mb-5">
            ✏️ Edit Pesanan
        </h2>

        <form method="POST" id="formEdit" enctype="multipart/form-data" class="space-y-3">
            @csrf
            @method('PUT')

            {{-- USER --}}
            <div>
                <label class="text-xs text-gray-500">Pilih User</label>
                <select name="user_id" id="edit_user"
                        class="w-full border rounded-xl p-2 focus:ring-2 focus:ring-yellow-400">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- TUGAS --}}
            <div>
                <label class="text-xs text-gray-500">Tugas</label>
                <input type="text" name="tugas" id="edit_tugas"
                       class="w-full border rounded-xl p-2 focus:ring-2 focus:ring-yellow-400">
            </div>

            {{-- DEADLINE --}}
            <div>
                <label class="text-xs text-gray-500">Deadline</label>
                <input type="date" name="deadline" id="edit_deadline"
                       class="w-full border rounded-xl p-2 focus:ring-2 focus:ring-yellow-400">
            </div>

            {{-- FILE --}}
            <div>
                <label class="text-xs text-gray-500">Ganti File (opsional)</label>
                <input type="file" name="file"
                       class="w-full border rounded-xl p-2 text-sm">
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                        onclick="closeEdit()"
                        class="px-4 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 text-sm">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-yellow-500 hover:bg-yellow-600 text-white text-sm">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>

<div id="modalTambah" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

    <div class="bg-white/90 backdrop-blur-xl p-6 rounded-3xl w-full max-w-md shadow-2xl border border-pink-200">

        <h2 class="text-xl font-bold text-center text-pink-500 mb-6">
            🌷 Tambah Pesanan
        </h2>

        <form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            {{-- USER --}}
            <div>
                <label class="text-sm text-gray-500">Pilih User</label>
                <select name="user_id"
                    class="w-full mt-1 border p-2 rounded-xl focus:ring-2 focus:ring-pink-300 outline-none">
                    <option value="">-- pilih user --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- TUGAS --}}
            <div>
                <label class="text-sm text-gray-500">Tugas</label>
                <input type="text" name="tugas" placeholder="Contoh: Rangkai bunga wedding"
                    class="w-full mt-1 border p-2 rounded-xl focus:ring-2 focus:ring-pink-300 outline-none">
            </div>

            {{-- DEADLINE --}}
            <div>
                <label class="text-sm text-gray-500">Deadline</label>
                <input type="date" name="deadline"
                    class="w-full mt-1 border p-2 rounded-xl focus:ring-2 focus:ring-pink-300 outline-none">
            </div>

            {{-- FILE --}}
            <div>
                <label class="text-sm text-gray-500">Upload File (opsional)</label>
                <input type="file" name="file"
                    class="w-full mt-1 border p-2 rounded-xl bg-gray-50">
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-end gap-3 pt-2">

                <button type="button" onclick="closeTambah()"
                    class="px-4 py-2 rounded-xl bg-gray-200 hover:bg-gray-300 transition">
                    Batal
                </button>

                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-pink-400 to-purple-400 text-white shadow hover:scale-105 transition">
                    Simpan 🌸
                </button>

            </div>

        </form>

    </div>
</div>

<div id="modalPreview" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-4 w-[90%] md:w-[700px] shadow-xl relative">

        <button onclick="closePreview()" class="absolute top-2 right-3 text-xl">✖</button>

        <h3 class="text-center font-bold mb-3 text-pink-500">📎 Preview File</h3>

        <div class="w-full h-[400px] flex items-center justify-center bg-gray-100 rounded-lg">

            <img id="previewImage"
                 class="max-h-full max-w-full object-contain hidden"/>

            <iframe id="previewFrame"
                    class="w-full h-full hidden"></iframe>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function openEdit(btn) {

    const id = btn.getAttribute('data-id');
    const user = btn.getAttribute('data-user');
    const tugas = btn.getAttribute('data-tugas');
    const deadline = btn.getAttribute('data-deadline');

    document.getElementById('edit_user').value = user;
    document.getElementById('edit_tugas').value = tugas;
    document.getElementById('edit_deadline').value = deadline;

    document.getElementById('formEdit').action = `/admin/update/${id}`;

    document.getElementById('modalEdit').classList.remove('hidden');
}

function closeEdit() {
    document.getElementById('modalEdit').classList.add('hidden');

}

function openTambah() {
    document.getElementById('modalTambah').classList.remove('hidden');
}

function closeTambah() {
    document.getElementById('modalTambah').classList.add('hidden');
}

function openPreview(url) {
    const image = document.getElementById('previewImage');
    const frame = document.getElementById('previewFrame');

    const ext = url.split('.').pop().toLowerCase();
    const imageExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (imageExt.includes(ext)) {
        image.src = url;
        image.classList.remove('hidden');
        frame.classList.add('hidden');
        frame.src = '';
    } else {
        frame.src = url;
        frame.classList.remove('hidden');
        image.classList.add('hidden');
        image.src = '';
    }

    document.getElementById('modalPreview').classList.remove('hidden');
}

function closePreview() {
    const image = document.getElementById('previewImage');
    const frame = document.getElementById('previewFrame');
    const modal = document.getElementById('modalPreview');

    image.src = '';
    frame.src = '';
    modal.classList.add('hidden');
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin mau hapus?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Ya, hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm' + id).submit();
        }
    });
}

@if(session('success'))
Swal.fire({
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    icon: 'success',
    confirmButtonColor: '#ec4899'
});
@endif

</script>

</x-app-layout>