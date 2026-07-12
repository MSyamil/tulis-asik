<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Guru - TulisAsik</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Fredoka', sans-serif; background-color: #f0f9ff; }

        .nav-item.active { background-color: #3b82f6; color: white; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.5); }
        .nav-item:hover:not(.active) { background-color: #eff6ff; color: #3b82f6; }
        .student-row { transition: all 0.2s; cursor: pointer; }
        .student-row:hover { transform: scale(1.01); background-color: #f8fafc; border-color: #3b82f6; z-index: 10; position: relative; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

        /* Modal Styles */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 50; backdrop-filter: blur(4px);
            align-items: center; justify-content: center;
        }
        .modal-open { display: flex; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
        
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
            <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-red-500">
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
            <a href="{{ route('guru.dashboard') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Daftar Kelas
            </a>
            <a href="#" class="nav-item active flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Laporan Siswa
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-full relative overflow-hidden">
        
        <div class="bg-white p-4 md:p-6 shadow-sm z-10 flex gap-4 items-center justify-between">
            
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="md:hidden text-gray-500 hover:text-blue-600 focus:outline-none p-1">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>

                <div class="hidden md:block">
                    <h2 class="text-2xl font-bold text-gray-800">Laporan Perkembangan 📊</h2>
                    <p class="text-sm text-gray-400">Pantau kemajuan belajar menulis siswa.</p>
                </div>
            </div>

            <div class="w-full md:w-auto">
    
            @if($classes->count() > 2)
                <div class="block md:hidden relative w-full">
                    <select onchange="switchClass(this.value)" id="mobileClassSelect"
                            class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 font-bold cursor-pointer">
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>

                <div class="hidden md:flex bg-gray-100 p-1 rounded-xl gap-1 overflow-x-auto hide-scroll max-w-lg">
                    @foreach($classes as $index => $class)
                        <button onclick="switchClass({{ $class->id }})" 
                                id="btnKelas{{ $class->id }}" 
                                class="px-6 py-2 rounded-lg text-sm font-bold transition-all whitespace-nowrap {{ $index == 0 ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-400 hover:bg-gray-200' }}">
                            {{ $class->name }}
                        </button>
                    @endforeach
                </div>

                @else
                    <div class="flex bg-gray-100 p-1 rounded-xl gap-1 w-full md:w-auto">
                        @foreach($classes as $index => $class)
                            <button onclick="switchClass({{ $class->id }})" 
                                    id="btnKelas{{ $class->id }}" 
                                    class="flex-1 md:flex-none px-6 py-2 rounded-lg text-sm font-bold transition-all whitespace-nowrap {{ $index == 0 ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-400 hover:bg-gray-200' }}">
                                {{ $class->name }}
                            </button>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-4 md:p-6 bg-sky-50">
            <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                
                <div class="grid grid-cols-12 gap-2 md:gap-4 p-4 bg-gray-50 border-b border-gray-200 text-gray-500 font-bold text-xs md:text-sm uppercase tracking-wider">
                    <div class="col-span-5 md:col-span-4 pl-2 md:pl-4">Nama Siswa</div>
                    <div class="col-span-2 md:col-span-3 text-center">Level</div>
                    <div class="col-span-2 md:col-span-3 text-center">Bintang</div>
                    <div class="col-span-3 md:col-span-2 text-center">Status</div>
                </div>

                <div id="studentListContainer" class="divide-y divide-gray-100">
                    </div>

            </div>
        </div>
    </main>

    <div id="detailModal" class="modal-overlay">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden m-4 flex flex-col max-h-[90vh]">
            
            <div class="bg-blue-600 p-4 flex justify-between items-center text-white shrink-0">
                <div class="flex items-center gap-3">
                    <div class="text-3xl" id="modalEmoji">👦🏻</div>
                    <div>
                        <h3 class="font-bold text-xl" id="modalName">Nama Siswa</h3>
                        <p class="text-xs opacity-80 text-blue-100">Riwayat Permainan</p>
                    </div>
                </div>
                <button onclick="closeModal()" class="bg-blue-700 hover:bg-blue-500 p-2 rounded-full transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Filter Tabs -->
            <div class="px-4 py-2.5 bg-gray-50 border-b border-gray-200 flex gap-2 overflow-x-auto shrink-0 select-none hide-scroll overflow-y-hidden" style="-webkit-overflow-scrolling: touch;">
                <button onclick="switchModalTab('all')" id="modalTab-all" class="px-3 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-blue-600 text-white shadow-sm">Semua</button>
                <button onclick="switchModalTab('angka')" id="modalTab-angka" class="px-3 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white text-gray-500 border border-gray-200 hover:bg-gray-100">🔢 Angka</button>
                <button onclick="switchModalTab('huruf')" id="modalTab-huruf" class="px-3 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white text-gray-500 border border-gray-200 hover:bg-gray-100">🔤 Huruf</button>
                <button onclick="switchModalTab('hijaiyah')" id="modalTab-hijaiyah" class="px-3 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white text-gray-500 border border-gray-200 hover:bg-gray-100">🕌 Hijaiyah</button>
                <button onclick="switchModalTab('berhitung')" id="modalTab-berhitung" class="px-3 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white text-gray-500 border border-gray-200 hover:bg-gray-100">🧮 Berhitung</button>
            </div>

            <div class="p-6 overflow-y-auto custom-scroll flex-1 bg-gray-50" id="modalContent">
                </div>

            <div class="p-4 border-t bg-white text-center shrink-0">
                <button onclick="closeModal()" class="text-blue-600 font-bold hover:underline">Tutup Laporan</button>
            </div>
        </div>
    </div>

    <script>
        // --- 1. MENGAMBIL DATA DARI DATABASE ---
        const allData = {
            @foreach($classes as $class)
                {{ $class->id }}: [
                    @foreach($class->students as $student)
                    {
                        id: {{ $student->id }},
                        name: "{{ $student->name }}",
                        gender: "{{ $student->gender }}",
                        current_level: {{ $student->current_level }},
                        total_stars: {{ $student->total_stars }},
                        scores: @json($student->scores->sortByDesc('created_at')->take(10)->values())
                    },
                    @endforeach
                ],
            @endforeach
        };

        let currentClassId = {{ $classes->first()->id ?? 0 }}; // Default kelas pertama

        // --- 2. RENDER LIST SISWA ---
        function renderStudents(classId) {
            const container = document.getElementById('studentListContainer');
            container.innerHTML = '';
            
            const students = allData[classId] || [];
            
            if(students.length === 0) {
                container.innerHTML = '<div class="p-8 text-center text-gray-400">Belum ada data siswa di kelas ini.</div>';
                return;
            }

            students.forEach(s => {
                const emoji = s.gender === 'L' ? '👦🏻' : '👧🏻';
                
                let status = "Aktif";
                let statusColor = "bg-green-100 text-green-700";
                
                if (s.total_stars == 0) {
                    status = "Baru";
                    statusColor = "bg-blue-100 text-blue-700";
                } else if (s.total_stars < 5) {
                    status = "Bimbingan"; // Dipendekkan untuk mobile
                    statusColor = "bg-red-100 text-red-700";
                }

                // Grid col span disesuaikan juga agar pas di mobile
                const html = `
                    <div class="student-row grid grid-cols-12 gap-2 md:gap-4 p-3 md:p-4 items-center border-b border-gray-50 last:border-0" 
                         onclick="openDetail(${s.id})">
                        <div class="col-span-5 md:col-span-4 flex items-center gap-2 md:gap-3 pl-2">
                            <div class="w-8 h-8 md:w-10 md:h-10 bg-gray-100 rounded-full flex items-center justify-center text-lg md:text-xl shadow-sm border border-gray-200 shrink-0">${emoji}</div>
                            <span class="font-bold text-gray-700 text-sm md:text-base truncate">${s.name}</span>
                        </div>
                        <div class="col-span-2 md:col-span-3 text-center">
                            <span class="font-bold text-gray-800 text-sm md:text-lg">Level ${s.current_level}</span>
                        </div>
                        <div class="col-span-2 md:col-span-3 text-center flex justify-center items-center gap-1 text-yellow-500 font-bold text-sm md:text-base">
                            <svg class="w-4 h-4 md:w-5 md:h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            ${s.total_stars}
                        </div>
                        <div class="col-span-3 md:col-span-2 text-center">
                            <span class="px-2 md:px-3 py-1 rounded-full text-[10px] md:text-xs font-bold ${statusColor}">${status}</span>
                        </div>
                    </div>
                `;
                container.innerHTML += html;
            });
        }

        // --- 3. SWITCH CLASS TAB ---
        function switchClass(classId) {
            document.querySelectorAll('[id^="btnKelas"]').forEach(btn => {
                // Class disesuaikan responsive paddingnya
                btn.className = "px-4 md:px-6 py-2 rounded-lg text-sm font-bold text-gray-400 hover:bg-gray-200 transition-all whitespace-nowrap";
            });
            
            const activeBtn = document.getElementById('btnKelas' + classId);
            if(activeBtn) {
                activeBtn.className = "px-4 md:px-6 py-2 rounded-lg text-sm font-bold shadow-sm transition-all bg-white text-blue-600 ring-1 ring-blue-100 whitespace-nowrap";
            }

            currentClassId = classId;
            renderStudents(classId);
        }

        let activeModalTab = 'all';
        let currentModalStudent = null;

        // --- 4. OPEN MODAL DETAIL (Tetap sama) ---
        function openDetail(studentId) {
            const students = allData[currentClassId];
            const student = students.find(s => s.id === studentId);
            
            if(!student) return;

            currentModalStudent = student;
            document.getElementById('modalName').innerText = student.name;
            document.getElementById('modalEmoji').innerText = student.gender === 'L' ? '👦🏻' : '👧🏻';
            
            switchModalTab('all');
            
            document.getElementById('detailModal').classList.add('modal-open');
        }

        function switchModalTab(tab) {
            activeModalTab = tab;
            
            const tabs = ['all', 'angka', 'huruf', 'hijaiyah', 'berhitung'];
            tabs.forEach(t => {
                const btn = document.getElementById('modalTab-' + t);
                if (btn) {
                    if (t === tab) {
                        btn.className = "px-3 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-blue-600 text-white shadow-sm";
                    } else {
                        btn.className = "px-3 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white text-gray-500 border border-gray-200 hover:bg-gray-100";
                    }
                }
            });
            
            renderModalScores();
        }

        function renderModalScores() {
            if (!currentModalStudent) return;
            const content = document.getElementById('modalContent');
            content.innerHTML = ''; 

            let filteredScores = currentModalStudent.scores;
            if (activeModalTab !== 'all') {
                filteredScores = filteredScores.filter(score => {
                    const lvlStr = String(score.level_number);
                    if (activeModalTab === 'angka') {
                        return /^\d+$/.test(lvlStr) || lvlStr.startsWith('Angka');
                    } else if (activeModalTab === 'huruf') {
                        return lvlStr.startsWith('Huruf');
                    } else if (activeModalTab === 'hijaiyah') {
                        return lvlStr.startsWith('Hijaiyah');
                    } else if (activeModalTab === 'berhitung') {
                        return lvlStr.startsWith('Berhitung');
                    }
                    return true;
                });
            }

            // Hitung statistik kategori
            let totalStars = 0;
            filteredScores.forEach(score => totalStars += score.stars);

            // Render summary card
            let summaryHtml = `
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 text-center">
                        <p class="text-[10px] text-blue-400 font-bold uppercase tracking-wider">Total Main</p>
                        <p class="text-lg font-bold text-blue-700">${filteredScores.length} Kali</p>
                    </div>
                    <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-3 text-center">
                        <p class="text-[10px] text-yellow-500 font-bold uppercase tracking-wider">Bintang Diraih</p>
                        <p class="text-lg font-bold text-yellow-600">${totalStars} ⭐</p>
                    </div>
                </div>
            `;

            if (filteredScores.length === 0) {
                content.innerHTML = summaryHtml + `
                    <div class="text-center py-10 opacity-50">
                        <div class="text-4xl mb-2">📝</div>
                        <p>Belum ada riwayat permainan.</p>
                    </div>
                `;
            } else {
                let html = summaryHtml + '<div class="space-y-3">';
                filteredScores.forEach(score => {
                    const date = new Date(score.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                    
                    let starDisplay = '';
                    for(let i=0; i<score.stars; i++) starDisplay += '⭐';

                    let title = "Latihan " + score.level_number;
                    const lvlStr = String(score.level_number);
                    if (/^\d+$/.test(lvlStr)) {
                        title = "Latihan Menulis Angka " + lvlStr;
                    } else if (lvlStr.startsWith("Angka") || lvlStr.startsWith("Huruf") || lvlStr.startsWith("Hijaiyah")) {
                        title = "Latihan Menulis " + lvlStr;
                    } else if (lvlStr.startsWith("Berhitung")) {
                        title = "Bermain " + lvlStr;
                    }

                    // Icon kategori permainan
                    let icon = '📝';
                    if (/^\d+$/.test(lvlStr) || lvlStr.startsWith("Angka")) icon = '🔢';
                    else if (lvlStr.startsWith("Huruf")) icon = '🔤';
                    else if (lvlStr.startsWith("Hijaiyah")) icon = '🕌';
                    else if (lvlStr.startsWith("Berhitung")) icon = '🧮';

                    html += `
                        <div class="bg-white border border-gray-200 rounded-xl p-4 flex justify-between items-center shadow-sm">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl shrink-0 bg-sky-50 p-2 rounded-lg">${icon}</span>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold mb-1">${date}</p>
                                    <p class="text-gray-700 font-bold">${title}</p>
                                </div>
                            </div>
                            <div class="text-yellow-500 text-sm tracking-widest">${starDisplay}</div>
                        </div>
                    `;
                });
                html += '</div>';
                content.innerHTML = html;
            }
        }

        function closeModal() {
            document.getElementById('detailModal').classList.remove('modal-open');
        }

        if(currentClassId) {
            renderStudents(currentClassId);
        }

    </script>
</body>
</html>