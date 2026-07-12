<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - TulisAsik</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        body { font-family: 'Fredoka', sans-serif; background-color: #f0f9ff; }
        .nav-item.active { background-color: #3b82f6; color: white; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.5); }
        .nav-item:hover:not(.active) { background-color: #eff6ff; color: #3b82f6; }

        /* Modal Animation */
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: visible !important; }
        .scale-up-center { animation: scale-up-center 0.3s cubic-bezier(0.390, 0.575, 0.565, 1.000) both; }
        @keyframes scale-up-center { 0% { transform: scale(0.5); } 100% { transform: scale(1); } }
        
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-sky-50 h-screen w-full flex overflow-hidden" x-data="{ sidebarOpen: false }">

    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity 
         class="fixed inset-0 z-20 bg-black bg-opacity-50 md:hidden" style="display: none;"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
           class="fixed inset-y-0 left-0 z-30 w-64 bg-white h-full shadow-xl flex flex-col transition-transform duration-300 ease-in-out md:static md:flex">
        
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-white font-bold shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </div>
                <h1 class="text-2xl font-bold text-blue-600 tracking-wide">Tulis<span class="text-pink-500">Asik</span></h1>
            </div>
            <button @click="sidebarOpen = false" class="md:hidden text-gray-500 hover:text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="relative p-6 flex flex-col border-b border-gray-100" x-data="{ userMenuOpen: false }">
            <button @click="userMenuOpen = !userMenuOpen" class="w-full flex items-center justify-between gap-3 text-left focus:outline-none hover:bg-gray-50 p-2 -m-2 rounded-xl transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-blue-100 border-2 border-blue-300 flex items-center justify-center text-xl">👩‍🏫</div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase">Guru</p>
                        <p class="text-gray-700 font-bold text-lg leading-tight">{{ Auth::user()->name ?? 'Ibu Guru' }}</p>
                    </div>
                </div>
                <svg class="w-5 h-5 text-gray-400 transform transition-transform" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <!-- Dropdown Menu (Mendorong konten di bawahnya) -->
            <div x-show="userMenuOpen" 
                 @click.away="userMenuOpen = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="w-full mt-3 bg-red-50/50 rounded-xl border border-red-100 overflow-hidden z-40 py-1"
                 style="display: none;">
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 text-red-500 hover:bg-red-50 font-bold px-4 py-3 text-left transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-2">
            <a href="#" class="nav-item active flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Daftar Kelas
            </a>
            <a href="{{ route('guru.laporan') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Laporan Siswa
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-full relative w-full">
        
        <div class="md:hidden p-4 bg-white shadow-sm flex items-center justify-between z-10 sticky top-0">
            <div class="flex items-center gap-2">
                 <h1 class="text-xl font-bold text-blue-600 tracking-wide">Tulis<span class="text-pink-500">Asik</span></h1>
            </div>
            <button @click="sidebarOpen = true" class="text-gray-600 hover:text-blue-500 focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 md:p-10 relative">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative animate-fade-in" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Pilih Kelas 🏫</h2>
                    <p class="text-gray-500">Silakan pilih kelas untuk melihat daftar siswa.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 max-w-4xl">
                
                @foreach($classes as $class)
                <div x-data="{ open: false }" class="relative bg-white rounded-2xl p-6 border-2 border-transparent shadow-lg group hover:border-blue-500 transition-all">
                    
                    <div class="absolute top-4 right-4 z-10">
                        <button @click="open = !open" class="text-gray-300 hover:text-gray-500 p-1 rounded-full hover:bg-gray-100 transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2" /><circle cx="12" cy="12" r="2" /><circle cx="12" cy="19" r="2" /></svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-20"
                             style="display: none;">
                            <button onclick="openEditModal({{ $class->id }}, '{{ $class->name }}')" class="w-full text-left px-4 py-3 text-sm text-gray-600 hover:bg-blue-50 hover:text-blue-600 font-bold flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Ubah Nama
                            </button>
                            <button onclick="openDeleteModal({{ $class->id }}, '{{ $class->name }}')" class="w-full text-left px-4 py-3 text-sm text-red-500 hover:bg-red-50 font-bold flex items-center gap-2 border-t border-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus Kelas
                            </button>
                        </div>
                    </div>

                    <div onclick="window.location.href='{{ route('guru.kelas.detail', $class->id) }}'" class="cursor-pointer flex items-center gap-6">
                        <div class="w-24 h-24 rounded-2xl bg-orange-100 text-orange-500 flex items-center justify-center text-5xl shadow-inner group-hover:scale-110 transition-transform duration-300">
                            🏫
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-1 group-hover:text-blue-600 transition-colors">{{ $class->name }}</h3>
                            <p class="text-sm text-gray-400 font-bold mb-3">Tahun Ajaran 2024/2025</p>
                            <div class="flex items-center gap-2">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">{{ $class->students_count }} Siswa</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <div onclick="openAddModal()" class="class-card min-h-[180px] rounded-2xl border-4 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400 hover:text-blue-500 hover:border-blue-400 hover:bg-white transition-all cursor-pointer group bg-transparent">
                    <div class="w-16 h-16 rounded-full bg-gray-200 group-hover:bg-blue-100 flex items-center justify-center mb-3 transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <span class="font-bold text-lg">Tambah Kelas Baru</span>
                </div>

            </div>
        </div>
    </main>

    <div id="addModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-2xl shadow-lg z-50 overflow-y-auto scale-up-center p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Tambah Kelas Baru 🏫</h3>
            <form action="{{ route('guru.kelas.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kelas</label>
                    <input type="text" name="name" class="shadow appearance-none border rounded-xl w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 border-gray-300" placeholder="Contoh: Kelas C" required>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeAddModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-xl">Batal</button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-xl shadow-md">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-2xl shadow-lg z-50 overflow-y-auto scale-up-center p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Ubah Nama Kelas ✏️</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kelas</label>
                    <input type="text" id="editNameInput" name="name" class="shadow appearance-none border rounded-xl w-full py-3 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500 border-gray-300" required>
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
            <h3 class="text-2xl font-bold text-gray-800 mb-2">Hapus Kelas?</h3>
            <p class="text-gray-500 mb-6">Anda yakin ingin menghapus <span id="deleteClassName" class="font-bold text-red-500"></span>? Semua data siswa dan nilai di dalamnya akan ikut terhapus permanen.</p>
            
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

    <script>
        // JS Modal Logic tetap sama
        function openAddModal() {
            const modal = document.getElementById('addModal');
            modal.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('modal-active');
        }
        function closeAddModal() {
            const modal = document.getElementById('addModal');
            modal.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('modal-active');
        }

        function openEditModal(id, name) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            const input = document.getElementById('editNameInput');
            form.action = `/kelas/${id}`; 
            input.value = name;
            modal.classList.remove('opacity-0', 'pointer-events-none');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('opacity-0', 'pointer-events-none');
        }

        function openDeleteModal(id, name) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const textName = document.getElementById('deleteClassName');
            form.action = `/kelas/${id}`;
            textName.innerText = name;
            modal.classList.remove('opacity-0', 'pointer-events-none');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('opacity-0', 'pointer-events-none');
        }
    </script>
</body>
</html>