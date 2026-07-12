<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa - {{ $class->name }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Fredoka', sans-serif; background-color: #f0f2f5; }
        .profile-card { transition: transform 0.2s; cursor: pointer; }
        .profile-card:hover { transform: translateY(-5px); }
        
        /* Modal Animation */
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: visible !important; }
        .scale-up-center { animation: scale-up-center 0.3s cubic-bezier(0.390, 0.575, 0.565, 1.000) both; }
        @keyframes scale-up-center { 0% { transform: scale(0.5); } 100% { transform: scale(1); } }
    </style>
</head>
<body class="p-6 md:p-10 flex justify-center min-h-screen">

    <div class="w-full max-w-6xl">
        
        <div class="flex items-center justify-between mb-8 relative">
            <a href="{{ route('guru.dashboard') }}" class="bg-white w-12 h-12 rounded-full flex items-center justify-center text-gray-500 shadow-sm border-2 border-white hover:text-blue-500 hover:scale-110 transition-all">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            
            <h1 class="text-3xl font-bold text-gray-800 absolute left-1/2 transform -translate-x-1/2 text-center w-full pointer-events-none">
                Daftar Siswa <span class="text-blue-600">{{ $class->name }}</span>
            </h1>
        </div>
        
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative text-center font-bold" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            
            @foreach($class->students as $student)
                <div x-data="{ open: false }" class="relative group">
                    
                    <div class="absolute top-2 right-2 z-20">
                        <button @click.stop="open = !open" class="text-gray-300 hover:text-gray-500 bg-white/50 hover:bg-white p-1 rounded-full transition-colors backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2" /><circle cx="12" cy="12" r="2" /><circle cx="12" cy="19" r="2" /></svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             class="absolute right-0 mt-1 w-32 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-30"
                             style="display: none;">
                            <button @click.stop="openEditModal({{ $student->id }}, '{{ $student->name }}', '{{ $student->gender }}')" class="w-full text-left px-4 py-2 text-sm text-gray-600 hover:bg-blue-50 hover:text-blue-600 font-bold">
                                ✏️ Ubah
                            </button>
                            <button @click.stop="openDeleteModal({{ $student->id }}, '{{ $student->name }}')" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50 font-bold border-t border-gray-100">
                                🗑️ Hapus
                            </button>
                        </div>
                    </div>

                    <div onclick="window.location.href='{{ route('game.play', $student->id) }}'" 
                         class="profile-card bg-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-sm border-2 border-transparent hover:border-blue-400 group h-full relative z-10">
                        <div class="text-6xl mb-3 transform group-hover:scale-110 transition-transform">
                            {{ $student->gender == 'L' ? '👦🏻' : '👧🏻' }}
                        </div>
                        <div class="font-bold text-lg text-gray-700 text-center uppercase">{{ $student->name }}</div>
                        <div class="text-xs text-yellow-500 font-bold mt-1">⭐ {{ $student->total_stars }}</div>
                    </div>
                </div>
            @endforeach

            {{-- Kartu Tamu: otomatis tampil di semua kelas karena ada di level template --}}
            <div class="relative group">
                <div onclick="window.location.href='{{ route('game.play', 'guest') }}'" 
                     class="profile-card bg-white rounded-2xl p-6 flex flex-col items-center justify-center shadow-sm border-2 border-dashed border-blue-300 hover:border-blue-400 group h-full relative z-10">
                    <div class="text-6xl mb-3 transform group-hover:scale-110 transition-transform">🧑‍🎓</div>
                    <div class="font-bold text-lg text-blue-500 text-center uppercase">Tamu</div>
                    <div class="text-xs text-gray-400 font-bold mt-1">Tanpa simpan data</div>
                </div>
            </div>

            <div onclick="openAddModal()" class="profile-card min-h-[180px] rounded-2xl border-4 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400 hover:text-green-500 hover:border-green-400 hover:bg-white transition-all bg-transparent">
                <div class="w-12 h-12 rounded-full bg-gray-200 group-hover:bg-green-100 flex items-center justify-center mb-2 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <span class="font-bold text-sm">Tambah Siswa</span>
            </div>

        </div>
    </div>

    <div id="addModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-2xl shadow-lg z-50 overflow-y-auto scale-up-center p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Siswa Baru 👶🏻</h3>
            <form action="{{ route('guru.student.store') }}" method="POST">
                @csrf
                <input type="hidden" name="class_id" value="{{ $class->id }}">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Panggilan</label>
                    <input type="text" name="name" class="shadow appearance-none border rounded-xl w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 border-gray-300 uppercase" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="gender" value="L" class="peer sr-only" required>
                            <div class="rounded-xl border-2 border-gray-200 p-3 text-center hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                <div class="text-3xl">👦🏻</div><div class="text-xs font-bold text-gray-600 mt-1">Laki-laki</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="gender" value="P" class="peer sr-only" required>
                            <div class="rounded-xl border-2 border-gray-200 p-3 text-center hover:bg-gray-50 peer-checked:border-pink-500 peer-checked:bg-pink-50 transition-all">
                                <div class="text-3xl">👧🏻</div><div class="text-xs font-bold text-gray-600 mt-1">Perempuan</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeAddModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-xl">Batal</button>
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-xl shadow-md">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-2xl shadow-lg z-50 overflow-y-auto scale-up-center p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Ubah Data Siswa ✏️</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Panggilan</label>
                    <input type="text" id="editName" name="name" class="shadow appearance-none border rounded-xl w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 border-gray-300 uppercase" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" id="genderL" name="gender" value="L" class="peer sr-only" required>
                            <div class="rounded-xl border-2 border-gray-200 p-3 text-center hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                <div class="text-3xl">👦🏻</div><div class="text-xs font-bold text-gray-600 mt-1">Laki-laki</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" id="genderP" name="gender" value="P" class="peer sr-only" required>
                            <div class="rounded-xl border-2 border-gray-200 p-3 text-center hover:bg-gray-50 peer-checked:border-pink-500 peer-checked:bg-pink-50 transition-all">
                                <div class="text-3xl">👧🏻</div><div class="text-xs font-bold text-gray-600 mt-1">Perempuan</div>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-xl">Batal</button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-xl shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-2xl shadow-lg z-50 overflow-y-auto scale-up-center p-6 text-center">
            <div class="text-5xl mb-4">🗑️</div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">Hapus Siswa?</h3>
            <p class="text-gray-500 mb-6">Anda yakin ingin menghapus <span id="deleteName" class="font-bold text-red-500"></span>? Semua nilai dan bintangnya akan hilang.</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-xl">Batal</button>
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-xl shadow-md">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/guru/kelas.js') }}"></script>
</body>
</html>