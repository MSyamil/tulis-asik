<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- Menampilkan Nama Siswa di Title -->
    <title>Main: {{ $student->name }} - TulisAsik</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700;900&display=swap" rel="stylesheet">

    <!-- CSRF Token untuk keamanan kirim data via AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: 'Fredoka', 'Arial Rounded MT Bold', sans-serif;
            overflow: hidden;
            overscroll-behavior: none;
        }

        @keyframes bounce-slow {
            0%, 100% { transform: translateY(-5%); }
            50% { transform: translateY(5%); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 3s infinite ease-in-out;
        }

        /* --- GAME CONTAINER --- */
        .game-wrapper {
            position: relative;
            width: 90vw; 
            max-width: 400px;
            aspect-ratio: 3 / 4; 
            height: auto;
            max-height: 60vh; 
            border: 6px solid #fbbf24;
            border-radius: 20px;
            background-color: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            touch-action: none; 
        }

        canvas {
            position: absolute;
            top: 0; left: 0;
            border-radius: 14px;
            width: 100%; height: 100%;
        }
        #bgCanvas { z-index: 1; }
        #drawCanvas { z-index: 2; }

        /* KONTROL */
        .controls-area {
            margin-top: 10px;
            width: 90%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        #statusText {
            font-size: 16px; font-weight: bold; color: #fff;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3); min-height: 24px;
        }

        /* TOMBOL UMUM */
        .btn-action {
            color: white; border: none; padding: 10px 24px;
            font-size: 16px; border-radius: 50px; cursor: pointer;
            font-weight: bold; font-family: 'Fredoka', sans-serif;
            transition: transform 0.1s;
        }
        .btn-action:active { transform: translateY(3px); box-shadow: none !important; }

        .btn-hapus { background-color: #ff5722; box-shadow: 0 4px #bf360c; }
        .btn-menu { background-color: #8b5cf6; box-shadow: 0 4px #6d28d9; margin-top: 5px; font-size: 14px; padding: 8px 20px;}

        /* MODAL POPUP */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7); z-index: 100;
            display: flex; justify-content: center; align-items: center;
            backdrop-filter: blur(5px);
        }
        .hidden-modal { display: none !important; }

        .modal-content {
            background: white; padding: 25px; width: 85%; max-width: 320px;
            border-radius: 25px; text-align: center;
            border: 5px solid #fbbf24;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: popUp 0.4s ease-out;
        }
        @keyframes popUp { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        /* GRID PEMILIHAN ANGKA */
        .number-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 15px;
        }
        .num-btn {
            background: #e0f2fe; border: 3px solid #38bdf8;
            color: #0284c7; font-size: 24px; font-weight: bold;
            padding: 10px; border-radius: 15px; cursor: pointer;
            box-shadow: 0 4px #0ea5e9; transition: all 0.1s;
        }
        .num-btn:active { transform: translateY(4px); box-shadow: none; }
        .num-btn:hover { background: #bae6fd; }

        h2 {
            color: white; text-shadow: 2px 2px 0px #fbbf24;
            font-size: 28px; margin-bottom: 5px;
        }

        .text-hore {
            font-family: 'Fredoka', cursive; font-size: 60px; font-weight: 900;
            color: #4ade80; 
            -webkit-text-stroke: 3px #15803d; 
            text-shadow: 4px 4px 0px #166534, 8px 8px 10px rgba(0,0,0,0.2);
            display: inline-block; animation: rubberBand 1s both; margin: 10px 0;
        }
        @keyframes rubberBand {
            0% { transform: scale3d(1, 1, 1); }
            30% { transform: scale3d(1.25, 0.75, 1); }
            40% { transform: scale3d(0.75, 1.25, 1); }
            50% { transform: scale3d(1.15, 0.85, 1); }
            65% { transform: scale3d(0.95, 1.05, 1); }
            75% { transform: scale3d(1.05, 0.95, 1); }
            100% { transform: scale3d(1, 1, 1); }
        }
    </style>
</head>
<body class="bg-sky-300 w-full h-screen relative select-none flex flex-col justify-center items-center">

    <!-- Tombol Kembali ke Detail Kelas -->
    <a href="{{ route('guru.kelas.detail', $student->class_id) }}" class="absolute top-2 left-2 md:top-6 md:left-6 z-50 bg-white hover:bg-gray-50 p-3 rounded-full shadow-lg border-4 border-white ring-2 ring-blue-200 transition-all hover:scale-110 active:scale-95 group">
        <svg class="w-6 h-6 md:w-8 md:h-8 text-blue-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
    </a>

    <div class="absolute top-2 right-2 animate-bounce-slow z-0 pointer-events-none">
        <svg class="w-16 h-16 drop-shadow-lg" viewBox="0 0 24 24" fill="#FACC15" stroke="#FACC15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path>
            <path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path>
            <path d="M2 12h2"></path><path d="M20 12h2"></path>
            <path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path>
        </svg>
    </div>
    <div class="absolute bottom-0 w-full h-24 bg-green-400 rounded-t-[40px] border-t-8 border-green-500 shadow-inner z-0 pointer-events-none"></div>

    <div class="relative z-10 flex flex-col items-center justify-center w-full h-full pb-4">
        
        <!-- Info Siswa -->
        <div class="mb-2 px-4 py-1 bg-white/30 rounded-full backdrop-blur-sm border border-white/50 text-white font-bold text-sm">
            Siswa: {{ $student->name }}
        </div>

        <h2>Angka: <span id="displayLevel" style="text-decoration: underline decoration-pink-500;">?</span></h2>

        <div class="game-wrapper" id="gameContainer">
            <canvas id="bgCanvas"></canvas>
            <canvas id="drawCanvas"></canvas>
        </div>

        <div class="controls-area">
            <div id="statusText">Pilih angka dulu yuk!</div>
            <div class="flex gap-2">
                <button class="btn-action btn-hapus" onclick="resetLevel()">Ulangi 🧹</button>
            </div>
            <button class="btn-action btn-menu" onclick="showMenu()">Ganti Angka 🔢</button>
        </div>
    </div>

    <!-- Modal Sukses -->
    <div id="successModal" class="modal-overlay hidden-modal">
        <div class="modal-content">
            <div style="font-size: 60px;" class="animate-bounce">🌟</div>
            <h2 class="text-hore">Hore!</h2>
            <p class="mb-4 text-gray-600 font-bold">Hebat sekali!</p>
            <div class="flex flex-col gap-2">
                <button class="btn-action" style="background: #3b82f6; box-shadow: 0 4px #1d4ed8;" onclick="nextLevel()">Lanjut Angka Berikutnya ➔</button>
                <button class="btn-action" style="background: #f59e0b; box-shadow: 0 4px #d97706;" onclick="showMenu()">Pilih Angka Lain</button>
            </div>
        </div>
    </div>

    <!-- Modal Pilih Angka -->
    <div id="menuModal" class="modal-overlay"> 
        <div class="modal-content">
            <h2 style="color: #0ea5e9; text-shadow: none; font-size: 24px;">Mau belajar angka berapa?</h2>
            
            <div class="number-grid">
                <button class="num-btn" onclick="selectLevel(0)">1</button>
                <button class="num-btn" onclick="selectLevel(1)">2</button>
                <button class="num-btn" onclick="selectLevel(2)">3</button>
                <button class="num-btn" onclick="selectLevel(3)">4</button>
                <button class="num-btn" onclick="selectLevel(4)">5</button>
                <button class="num-btn" onclick="selectLevel(5)">6</button>
                <button class="num-btn" onclick="selectLevel(6)">7</button>
                <button class="num-btn" onclick="selectLevel(7)">8</button>
                <button class="num-btn" onclick="selectLevel(8)">9</button>
                <div style="grid-column: 2;">
                    <button class="num-btn w-full" onclick="selectLevel(9)">0</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- DATA & SETUP ---
        const levels = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '0'];
        let currentLevelIndex = 0;
        
        // ID Siswa dari Controller (Blade)
        const currentStudentId = @json($student->id); 

        const container = document.getElementById('gameContainer');
        const drawCanvas = document.getElementById('drawCanvas');
        const drawCtx = drawCanvas.getContext('2d');
        const bgCanvas = document.getElementById('bgCanvas');
        const bgCtx = bgCanvas.getContext('2d');
        const logicCanvas = document.createElement('canvas'); 
        const logicCtx = logicCanvas.getContext('2d');

        const statusText = document.getElementById('statusText');
        const displayLevel = document.getElementById('displayLevel');
        const successModal = document.getElementById('successModal');
        const menuModal = document.getElementById('menuModal');

        // --- SISTEM MENU ---
        function showMenu() {
            successModal.classList.add('hidden-modal');
            menuModal.classList.remove('hidden-modal');
        }

        function selectLevel(index) {
            currentLevelIndex = index;
            menuModal.classList.add('hidden-modal'); 
            
            setTimeout(() => {
                resizeCanvases();
                displayLevel.innerText = levels[currentLevelIndex];
                statusText.innerText = "Ikuti garis abu-abu ya...";
                statusText.style.color = "#fff";
            }, 100);
        }

        // --- GAME LOGIC ---
        function resizeCanvases() {
            const rect = container.getBoundingClientRect();
            const w = Math.floor(rect.width);
            const h = Math.floor(rect.height);

            drawCanvas.width = w; drawCanvas.height = h;
            bgCanvas.width = w; bgCanvas.height = h;
            logicCanvas.width = w; logicCanvas.height = h;

            drawLevel();
        }

        function drawLevel() {
            const text = levels[currentLevelIndex];
            const w = drawCanvas.width;
            const h = drawCanvas.height;
            const fontSize = Math.max(100, w * 0.7); 

            // 1. Background (Visual)
            bgCtx.clearRect(0, 0, w, h);
            bgCtx.font = `bold ${fontSize}px 'Fredoka', Arial`;
            bgCtx.textAlign = 'center';
            bgCtx.textBaseline = 'middle';
            bgCtx.fillStyle = '#e5e7eb'; 
            bgCtx.fillText(text, w/2, h/2 + (fontSize * 0.05)); 

            // 2. Logic (Hitam)
            logicCtx.clearRect(0, 0, w, h);
            logicCtx.font = `bold ${fontSize}px 'Fredoka', Arial`; 
            logicCtx.textAlign = 'center';
            logicCtx.textBaseline = 'middle';
            logicCtx.fillStyle = '#000000';
            logicCtx.fillText(text, w/2, h/2 + (fontSize * 0.05));

            // Reset Brush
            drawCtx.clearRect(0, 0, w, h);
            drawCtx.lineCap = 'round';
            drawCtx.lineJoin = 'round';
            drawCtx.strokeStyle = '#3b82f6'; 
            drawCtx.lineWidth = Math.max(50, w * 0.09); 
        }

        window.addEventListener('resize', () => setTimeout(resizeCanvases, 200));

        // --- DRAWING SYSTEM ---
        let isDrawing = false;

        function startDraw(e) { isDrawing = true; draw(e); }
        function stopDraw() { if (isDrawing) { isDrawing = false; drawCtx.beginPath(); validateDrawing(); } }

        function draw(e) {
            if (!isDrawing) return;
            e.preventDefault(); 
            const rect = drawCanvas.getBoundingClientRect();
            let clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
            let clientY = e.type.includes('touch') ? e.touches[0].clientY : e.clientY;
            const x = clientX - rect.left;
            const y = clientY - rect.top;

            drawCtx.lineTo(x, y);
            drawCtx.stroke();
            drawCtx.beginPath();
            drawCtx.moveTo(x, y);
        }

        // --- VALIDASI ---
        function validateDrawing() {
            const w = drawCanvas.width;
            const h = drawCanvas.height;
            const userImg = drawCtx.getImageData(0, 0, w, h).data;
            const logicImg = logicCtx.getImageData(0, 0, w, h).data;

            let hits = 0; let misses = 0; let targetArea = 0; 

            for (let i = 3; i < userImg.length; i += 16) {
                const isTarget = logicImg[i] > 100; 
                if (isTarget) targetArea++;
                const isUserDrawn = userImg[i] > 50; 
                if (isUserDrawn) { isTarget ? hits++ : misses++; }
            }

            let totalCoretan = hits + misses;
            if (totalCoretan === 0) return;

            let completion = (targetArea === 0) ? 0 : (hits / targetArea) * 100;
            let accuracy = (hits / totalCoretan) * 100;

            if (totalCoretan > (targetArea * 0.05)) { 
                if (accuracy < 40) { 
                    statusText.innerText = "Keluar garis! Coba pelan-pelan.";
                    statusText.style.color = "#ef4444"; 
                } else if (completion < 85) {
                    statusText.innerText = "Ayo penuhi warnanya!";
                    statusText.style.color = "#fbbf24"; 
                } else {
                    statusText.innerText = "Sempurna!";
                    statusText.style.color = "#22c55e"; 
                    
                    // --- SIMPAN SKOR KE DATABASE ---
                    // Angka yg dimainkan = levels[currentLevelIndex]
                    // Bintang = 3 (Karena Sempurna)
                    saveScoreToServer(levels[currentLevelIndex], 3); 
                    
                    showSuccess();
                }
            }
        }

        // --- FUNGSI SAVE SCORE KE LARAVEL ---
        function saveScoreToServer(levelNum, stars) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch("{{ route('game.save') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    student_id: currentStudentId,
                    level: levelNum,
                    stars: stars
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log("Skor tersimpan! Total bintang sekarang: " + data.new_total_stars);
                // Opsional: Bisa tampilkan notifikasi kecil kalau mau
            })
            .catch(error => console.error('Error saving score:', error));
        }

        function showSuccess() { successModal.classList.remove('hidden-modal'); }

        function nextLevel() {
            currentLevelIndex++;
            if (currentLevelIndex >= levels.length) currentLevelIndex = 0;
            successModal.classList.add('hidden-modal');
            selectLevel(currentLevelIndex);
        }

        function resetLevel() {
            drawCtx.clearRect(0, 0, drawCanvas.width, drawCanvas.height);
            statusText.innerText = "Ayo coba lagi!";
            statusText.style.color = "#fff";
        }

        // --- EVENT LISTENERS ---
        drawCanvas.addEventListener('mousedown', startDraw);
        drawCanvas.addEventListener('mousemove', draw);
        drawCanvas.addEventListener('mouseup', stopDraw);
        drawCanvas.addEventListener('mouseleave', stopDraw);

        drawCanvas.addEventListener('touchstart', (e) => startDraw(e), {passive: false});
        drawCanvas.addEventListener('touchmove', (e) => draw(e), {passive: false});
        drawCanvas.addEventListener('touchend', stopDraw);
        
        // Auto show menu on load
        window.onload = function() {
            showMenu();
        }
    </script>
</body>
</html>