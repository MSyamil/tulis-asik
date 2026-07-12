<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Laporan Perkembangan - TulisAsik</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Fredoka', sans-serif;
            background-color: #f0f9ff;
            -webkit-tap-highlight-color: transparent;
        }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up { animation: slideUp 0.5s ease-out forwards; }

        .accordion-content {
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
            max-height: 0; opacity: 0; overflow: hidden;
        }
        .accordion-open .accordion-content {
            max-height: 500px; opacity: 1; overflow-y: auto;
        }
        .accordion-icon { transition: transform 0.3s ease; }
        .accordion-open .accordion-icon { transform: rotate(180deg); }
    </style>
</head>
<body class="bg-sky-300 min-h-screen relative overflow-x-hidden">

    <!-- Background Dekorasi -->
    <div class="absolute top-0 left-0 w-full h-40 bg-sky-400 rounded-b-[50px] z-0"></div>
    <div class="absolute top-4 right-4 text-yellow-300 opacity-80 z-0">
        <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
    </div>

    <div class="relative z-10 max-w-md mx-auto h-full flex flex-col p-4">
        
        <!-- Header -->
        <header class="flex items-center gap-4 mb-6 mt-2 text-white">
            <div class="w-16 h-16 bg-white rounded-full border-4 border-yellow-400 flex items-center justify-center text-4xl shadow-lg">
                {{ $student->gender == 'L' ? '👦🏻' : '👧🏻' }}
            </div>
            <div>
                <p class="text-sm opacity-90 font-medium">Halo, Orang Tua dari</p>
                <h1 class="text-3xl font-bold tracking-wide uppercase">{{ $student->name }}</h1>
            </div>
        </header>

        <!-- Stats Card -->
        <div class="bg-white rounded-2xl p-4 shadow-xl mb-6 flex justify-around items-center border-b-4 border-blue-200 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="text-center">
                <div class="text-3xl mb-1">⭐</div>
                <div class="text-2xl font-bold text-gray-700">{{ $student->total_stars }}</div>
                <div class="text-xs text-gray-400 font-medium">Total Bintang</div>
            </div>
            <div class="w-px h-12 bg-gray-200"></div>
            <div class="text-center">
                <div class="text-3xl mb-1">🎯</div>
                <div class="text-2xl font-bold text-gray-700">Angka {{ $student->current_level }}</div>
                <div class="text-xs text-gray-400 font-medium">Level Terakhir</div>
            </div>
        </div>

        <div class="flex-1 pb-10">
            <h2 class="text-white font-bold text-xl mb-3 flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Laporan Bulanan
            </h2>

            <!-- Game Filter Tabs -->
            <div class="flex gap-2 overflow-x-auto pb-4 -mx-4 px-4 hide-scroll select-none shrink-0 overflow-y-hidden" style="-webkit-overflow-scrolling: touch;">
                <button onclick="filterParentScores('all')" id="parentTab-all" class="px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white text-sky-600 shadow-md border-2 border-white">🏠 Semua</button>
                <button onclick="filterParentScores('angka')" id="parentTab-angka" class="px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white/25 text-white border-2 border-transparent hover:bg-white/30">🔢 Angka</button>
                <button onclick="filterParentScores('huruf')" id="parentTab-huruf" class="px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white/25 text-white border-2 border-transparent hover:bg-white/30">🔤 Huruf</button>
                <button onclick="filterParentScores('hijaiyah')" id="parentTab-hijaiyah" class="px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white/25 text-white border-2 border-transparent hover:bg-white/30">🕌 Hijaiyah</button>
                <button onclick="filterParentScores('berhitung')" id="parentTab-berhitung" class="px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white/25 text-white border-2 border-transparent hover:bg-white/30">🧮 Berhitung</button>
            </div>

            <div id="reportContainer" class="space-y-4">
                <!-- Data Laporan akan di-render di sini menggunakan JavaScript -->
            </div>
        </div>

        <div class="text-center mt-4 mb-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-white/80 text-sm hover:text-white underline decoration-dashed">
                    Keluar Akun
                </button>
            </form>
        </div>
    </div>

    <script>
        // --- DATA LAPORAN ---
        const allScores = @json($student->scores->values());
        let currentParentFilter = 'all';

        // Map nama bulan bahasa Inggris ke bahasa Indonesia
        const indonesianMonths = {
            'January': 'Januari', 'February': 'Februari', 'March': 'Maret', 'April': 'April',
            'May': 'Mei', 'June': 'Juni', 'July': 'Juli', 'August': 'Agustus',
            'September': 'September', 'October': 'Oktober', 'November': 'November', 'December': 'Desember'
        };

        // Fungsi Toggle Accordion
        window.toggleAccordion = function(element) {
            const parent = element.parentElement;
            const container = document.getElementById('reportContainer');
            const isCurrentlyOpen = parent.classList.contains('accordion-open');

            // Tutup semua
            const allMonths = container.querySelectorAll('.accordion-open');
            allMonths.forEach(monthCard => {
                monthCard.classList.remove('accordion-open');
            });

            // Buka yang diklik jika sebelumnya tertutup
            if (!isCurrentlyOpen) {
                parent.classList.add('accordion-open');
            }
        }

        // Fungsi Filter Skor
        function filterParentScores(category) {
            currentParentFilter = category;
            
            // Update class button tab active/inactive
            const categories = ['all', 'angka', 'huruf', 'hijaiyah', 'berhitung'];
            categories.forEach(cat => {
                const btn = document.getElementById('parentTab-' + cat);
                if (btn) {
                    if (cat === category) {
                        btn.className = "px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white text-sky-600 shadow-md border-2 border-white";
                    } else {
                        btn.className = "px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-white/25 text-white border-2 border-transparent hover:bg-white/30";
                    }
                }
            });
            
            renderParentScores();
        }

        // Fungsi Render Laporan per Bulan
        function renderParentScores() {
            const container = document.getElementById('reportContainer');
            container.innerHTML = '';
            
            // 1. Filter scores
            let filtered = allScores;
            if (currentParentFilter !== 'all') {
                filtered = allScores.filter(score => {
                    const lvlStr = String(score.level_number);
                    if (currentParentFilter === 'angka') {
                        return /^\d+$/.test(lvlStr) || lvlStr.startsWith('Angka');
                    } else if (currentParentFilter === 'huruf') {
                        return lvlStr.startsWith('Huruf');
                    } else if (currentParentFilter === 'hijaiyah') {
                        return lvlStr.startsWith('Hijaiyah');
                    } else if (currentParentFilter === 'berhitung') {
                        return lvlStr.startsWith('Berhitung');
                    }
                    return true;
                });
            }
            
            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="bg-white/90 rounded-xl p-6 text-center animate-slide-up">
                        <div class="text-4xl mb-2">🎮</div>
                        <h3 class="font-bold text-gray-600">Belum Ada Permainan</h3>
                        <p class="text-sm text-gray-400 mt-1">Ayo main game di kelas bersama Guru!</p>
                    </div>
                `;
                return;
            }
            
            // 2. Group by Month (November 2025 dll)
            const grouped = {};
            filtered.forEach(score => {
                const dateObj = new Date(score.created_at);
                const monthNameEng = dateObj.toLocaleString('en-US', { month: 'long' });
                const year = dateObj.getFullYear();
                const monthIndo = indonesianMonths[monthNameEng] || monthNameEng;
                const key = `${monthIndo} ${year}`;
                
                if (!grouped[key]) {
                    grouped[key] = [];
                }
                grouped[key].push(score);
            });
            
            // 3. Render accordion untuk tiap bulan
            let index = 0;
            for (const [month, scores] of Object.entries(grouped)) {
                const isOpen = index === 0 ? 'accordion-open' : '';
                const delay = 0.2 + (index * 0.1);
                
                let scoreRows = '';
                scores.forEach(score => {
                    const dateObj = new Date(score.created_at);
                    const formattedDate = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                    
                    let starDisplay = '';
                    for (let i = 0; i < 3; i++) {
                        if (i < score.stars) {
                            starDisplay += '<span>⭐</span>';
                        } else {
                            starDisplay += '<span class="opacity-30 grayscale">⭐</span>';
                        }
                    }
                    
                    const lvlStr = String(score.level_number);
                    let title = "Latihan " + lvlStr;
                    if (/^\d+$/.test(lvlStr)) {
                        title = "Latihan Angka " + lvlStr;
                    } else if (lvlStr.startsWith("Angka") || lvlStr.startsWith("Huruf") || lvlStr.startsWith("Hijaiyah")) {
                        title = "Latihan " + lvlStr;
                    } else if (lvlStr.startsWith("Berhitung")) {
                        title = "Bermain " + lvlStr;
                    }
                    
                    let statusText = '';
                    let statusColor = '';
                    if (score.stars === 3) {
                        statusText = 'Sempurna!';
                        statusColor = 'text-green-500';
                    } else if (score.stars === 2) {
                        statusText = 'Bagus';
                        statusColor = 'text-yellow-500';
                    } else {
                        statusText = 'Cukup';
                        statusColor = 'text-orange-500';
                    }
                    
                    // Icon kategori permainan
                    let icon = '📝';
                    if (/^\d+$/.test(lvlStr) || lvlStr.startsWith("Angka")) icon = '🔢';
                    else if (lvlStr.startsWith("Huruf")) icon = '🔤';
                    else if (lvlStr.startsWith("Hijaiyah")) icon = '🕌';
                    else if (lvlStr.startsWith("Berhitung")) icon = '🧮';
                    
                    scoreRows += `
                        <div class="border border-gray-100 rounded-lg p-3 flex justify-between items-center hover:bg-gray-50">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl shrink-0 bg-sky-50 p-1.5 rounded-lg">${icon}</span>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">
                                        ${formattedDate}
                                    </p>
                                    <p class="text-gray-700 font-bold">${title}</p>
                                    <p class="text-xs ${statusColor} font-bold mt-0.5">${statusText}</p>
                                </div>
                            </div>
                            <div class="text-lg flex gap-1">
                                ${starDisplay}
                            </div>
                        </div>
                    `;
                });
                
                const html = `
                    <div class="bg-white rounded-xl overflow-hidden shadow-md animate-slide-up ${isOpen}" style="animation-delay: ${delay}s;">
                        <!-- Header Accordion -->
                        <div class="p-4 flex justify-between items-center cursor-pointer bg-blue-50 hover:bg-blue-100 transition-colors" onclick="toggleAccordion(this)">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-500 text-white p-2 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <h3 class="font-bold text-gray-700 text-lg">${month}</h3>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold bg-blue-200 text-blue-800 px-2 py-1 rounded-full">${scores.length} Main</span>
                                <svg class="accordion-icon w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <!-- Isi Accordion (Daftar Skor) -->
                        <div class="accordion-content bg-white">
                            <div class="p-2 space-y-2">
                                ${scoreRows}
                            </div>
                        </div>
                    </div>
                `;
                
                container.innerHTML += html;
                index++;
            }
        }

        // Render awal setelah DOM terisi
        window.addEventListener('DOMContentLoaded', () => {
            filterParentScores('all');
        });
    </script>
</body>
</html>