<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Main Hijaiyah: {{ $student->name }} - TulisAsik</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700;900&family=Noto+Naskh+Arabic:wght@700&display=swap" rel="stylesheet">

    <!-- CSRF Token -->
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

        .game-wrapper {
            position: relative;
            width: 90vw; 
            max-width: 400px;
            aspect-ratio: 3 / 4; 
            height: auto;
            max-height: 60vh; 
            border: 6px solid #8b5cf6;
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
            transition: transform 0.1s, box-shadow 0.1s;
        }
        .btn-action:active { transform: translateY(4px); box-shadow: none !important; }

        .btn-hapus { background-color: #ff5722; box-shadow: 0 4px #bf360c; }
        .btn-menu { background-color: #8b5cf6; box-shadow: 0 4px #6d28d9; margin-top: 5px; font-size: 14px; padding: 8px 20px;}

        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7); z-index: 100;
            display: flex; justify-content: center; align-items: center;
            backdrop-filter: blur(5px);
        }
        .hidden-modal { display: none !important; }

        .modal-content {
            background: white; padding: 30px 25px; width: 90%; max-width: 365px;
            border-radius: 32px; text-align: center;
            border: 8px solid #c084fc;
            box-shadow: 0 10px 0px #7c3aed, 0 20px 30px rgba(0,0,0,0.15);
            animation: popUp 0.4s ease-out;
        }
        @keyframes popUp { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .hijaiyah-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 15px;
            max-height: 250px;
            overflow-y: auto;
            direction: rtl; /* right to left display for Hijaiyah */
            padding-left: 4px;
        }
        @media (min-width: 480px) {
            .hijaiyah-grid {
                grid-template-columns: repeat(5, 1fr);
                max-height: 280px;
            }
        }
        .hijaiyah-grid::-webkit-scrollbar { width: 6px; }
        .hijaiyah-grid::-webkit-scrollbar-thumb { background-color: #ddd6fe; border-radius: 10px; }

        .hij-btn {
            background: #f5f3ff; border: 3px solid #c084fc;
            color: #7c3aed; font-size: 20px; font-weight: bold;
            font-family: 'Noto Naskh Arabic', serif;
            padding: 8px 4px; border-radius: 12px; cursor: pointer;
            box-shadow: 0 4px #a855f7; transition: all 0.1s;
        }
        @media (min-width: 480px) {
            .hij-btn {
                font-size: 24px;
                padding: 8px;
            }
        }
        .hij-btn:active { transform: translateY(4px); box-shadow: none; }
        .hij-btn:hover { background: #fae8ff; }

        h2 {
            color: white; text-shadow: 2px 2px 0px #8b5cf6;
            font-size: 28px; margin-bottom: 5px;
        }

        .text-hore {
            font-family: 'Fredoka', cursive; font-size: 54px; font-weight: 900;
            color: #4ade80; 
            -webkit-text-stroke: 2.5px #15803d; 
            text-shadow: 4px 4px 0px #166534, 8px 8px 10px rgba(0,0,0,0.15);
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
        
        /* Auto scale down elements on short screen heights */
        @media (max-height: 720px) {
            .game-wrapper {
                max-width: 290px !important;
                max-height: 50vh !important;
            }
            .game-title {
                font-size: 20px !important;
                margin-bottom: 2px !important;
            }
            .controls-area {
                margin-top: 5px !important;
                gap: 4px !important;
            }
            #statusText {
                font-size: 14px !important;
                min-height: 20px !important;
            }
            .btn-action {
                padding: 8px 20px !important;
                font-size: 14px !important;
            }
            
            /* Success modal responsive tweaks */
            .modal-content {
                padding: 16px 20px !important;
                border-radius: 24px !important;
                border-width: 6px !important;
                box-shadow: 0 6px 0px #7c3aed, 0 10px 20px rgba(0,0,0,0.15) !important;
            }
            .text-hore {
                font-size: 36px !important;
                -webkit-text-stroke: 1.5px #15803d !important;
                margin: 4px 0 !important;
            }
        }
    </style>
</head>
<body class="bg-sky-300 w-full h-screen relative select-none flex flex-col justify-center items-center">

    <!-- Tombol Kembali ke Hub Game -->
    <a href="{{ route('game.play', $student->id) }}" class="absolute top-2 left-2 md:top-6 md:left-6 z-50 bg-white hover:bg-gray-50 p-3 rounded-full shadow-lg border-4 border-white ring-2 ring-blue-200 transition-all hover:scale-110 active:scale-95 group">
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

    <div class="relative z-10 flex flex-col items-center justify-center w-full py-4">
        
        <!-- Info Siswa -->
        <div class="mb-2 px-4 py-1 bg-white/30 rounded-full backdrop-blur-sm border border-white/50 text-white font-bold text-sm">
            Siswa: {{ $student->name }}
        </div>

        <h2 class="game-title">Huruf: <span id="displayLevel" style="font-family: 'Noto Naskh Arabic', serif; text-decoration: underline decoration-pink-500;">?</span></h2>

        <div class="game-wrapper" id="gameContainer">
            <canvas id="bgCanvas"></canvas>
            <canvas id="drawCanvas"></canvas>
        </div>

        <div class="controls-area">
            <div id="statusText">Pilih huruf dulu yuk!</div>
            <div class="flex gap-2">
                <button class="btn-action bg-emerald-500 hover:bg-emerald-400 shadow-[0_4px_#047857]" onclick="checkAnswerNow()">Cek Jawaban ✔</button>
                <button class="btn-action btn-hapus" onclick="resetLevel()">Ulangi 🧹</button>
            </div>
            <button class="btn-action btn-menu" onclick="showMenu()">Ganti Huruf 🕌</button>
        </div>
    </div>

    <!-- Modal Sukses -->
    <div id="successModal" class="modal-overlay hidden-modal">
        <div class="modal-content">
            <div style="font-size: 60px;" class="animate-bounce">🌟</div>
            <h2 class="text-hore">Hore!</h2>
            <p class="mb-4 text-gray-600 font-bold">Hebat sekali!</p>
            <div class="flex flex-col gap-2">
                <button class="btn-action" style="background: #3b82f6; box-shadow: 0 4px #1d4ed8;" onclick="nextLevel()">Lanjut Huruf Berikutnya ➔</button>
                <button class="btn-action" style="background: #8b5cf6; box-shadow: 0 4px #6d28d9;" onclick="showMenu()">Pilih Huruf Lain</button>
            </div>
        </div>
    </div>

    <!-- Modal Pilih Huruf -->
    <div id="menuModal" class="modal-overlay"> 
        <div class="modal-content">
            <h2 style="color: #7c3aed; text-shadow: none; font-size: 24px;">Mau belajar huruf apa?</h2>
            
            <div class="hijaiyah-grid" id="hijaiyahGrid">
                <!-- Javascript will populate Hijaiyah buttons here -->
            </div>
        </div>
    </div>

    <script>
        // --- DATA & SETUP ---
        const levels = ['ا', 'ب', 'ت', 'ث', 'ج', 'ح', 'خ', 'د', 'ذ', 'ر', 'ز', 'س', 'ش', 'ص', 'ض', 'ط', 'ظ', 'ع', 'غ', 'ف', 'ق', 'ك', 'ل', 'م', 'ن', 'و', 'ه', 'ي'];
        
        let currentLevelIndex = 0;
        const currentStudentId = @json($student->id); 

        const container = document.getElementById('gameContainer');
        const drawCanvas = document.getElementById('drawCanvas');
        const drawCtx = drawCanvas.getContext('2d');
        const bgCanvas = document.getElementById('bgCanvas');
        const bgCtx = bgCanvas.getContext('2d');
        const logicCanvas = document.createElement('canvas'); 
        const logicCtx = logicCanvas.getContext('2d');

        // Canvas toleransi kebocoran coretan (leakage)
        const toleranceCanvas = document.createElement('canvas');
        const toleranceCtx = toleranceCanvas.getContext('2d');

        const statusText = document.getElementById('statusText');
        const displayLevel = document.getElementById('displayLevel');
        const successModal = document.getElementById('successModal');
        const menuModal = document.getElementById('menuModal');
        const hijaiyahGrid = document.getElementById('hijaiyahGrid');

        // Checkpoint data berbasis persentase canvas (w, h)
        const hijaiyahCheckpoints = {
            'ا': [{x: 0.5, y: 0.25}, {x: 0.5, y: 0.55}, {x: 0.5, y: 0.85}],
            'ب': [{x: 0.7, y: 0.55}, {x: 0.5, y: 0.68}, {x: 0.3, y: 0.55}, {x: 0.5, y: 0.85}],
            'ت': [{x: 0.7, y: 0.55}, {x: 0.5, y: 0.68}, {x: 0.3, y: 0.55}, {x: 0.45, y: 0.4}, {x: 0.55, y: 0.4}],
            'ث': [{x: 0.7, y: 0.55}, {x: 0.5, y: 0.68}, {x: 0.3, y: 0.55}, {x: 0.45, y: 0.4}, {x: 0.55, y: 0.4}, {x: 0.5, y: 0.32}],
            'ج': [{x: 0.35, y: 0.4}, {x: 0.65, y: 0.4}, {x: 0.5, y: 0.6}, {x: 0.35, y: 0.78}, {x: 0.55, y: 0.78}, {x: 0.5, y: 0.6}],
            'ح': [{x: 0.35, y: 0.4}, {x: 0.65, y: 0.4}, {x: 0.5, y: 0.6}, {x: 0.35, y: 0.78}, {x: 0.55, y: 0.78}],
            'خ': [{x: 0.35, y: 0.4}, {x: 0.65, y: 0.4}, {x: 0.5, y: 0.6}, {x: 0.35, y: 0.78}, {x: 0.55, y: 0.78}, {x: 0.5, y: 0.25}],
            'د': [{x: 0.6, y: 0.45}, {x: 0.42, y: 0.58}, {x: 0.6, y: 0.72}],
            'ذ': [{x: 0.6, y: 0.45}, {x: 0.42, y: 0.58}, {x: 0.6, y: 0.72}, {x: 0.5, y: 0.3}],
            'ر': [{x: 0.6, y: 0.48}, {x: 0.5, y: 0.68}, {x: 0.35, y: 0.78}],
            'ز': [{x: 0.6, y: 0.48}, {x: 0.5, y: 0.68}, {x: 0.35, y: 0.78}, {x: 0.58, y: 0.32}],
            'س': [{x: 0.68, y: 0.42}, {x: 0.62, y: 0.52}, {x: 0.56, y: 0.42}, {x: 0.5, y: 0.52}, {x: 0.45, y: 0.52}, {x: 0.35, y: 0.72}, {x: 0.5, y: 0.72}],
            'ش': [{x: 0.68, y: 0.42}, {x: 0.62, y: 0.52}, {x: 0.56, y: 0.42}, {x: 0.5, y: 0.52}, {x: 0.35, y: 0.72}, {x: 0.5, y: 0.72}, {x: 0.5, y: 0.28}, {x: 0.62, y: 0.28}, {x: 0.56, y: 0.2}],
            'ص': [{x: 0.55, y: 0.58}, {x: 0.7, y: 0.52}, {x: 0.55, y: 0.45}, {x: 0.42, y: 0.58}, {x: 0.3, y: 0.72}, {x: 0.45, y: 0.72}],
            'ض': [{x: 0.55, y: 0.58}, {x: 0.7, y: 0.52}, {x: 0.55, y: 0.45}, {x: 0.42, y: 0.58}, {x: 0.3, y: 0.72}, {x: 0.45, y: 0.72}, {x: 0.62, y: 0.32}],
            'ط': [{x: 0.55, y: 0.62}, {x: 0.7, y: 0.55}, {x: 0.55, y: 0.48}, {x: 0.4, y: 0.62}, {x: 0.48, y: 0.28}, {x: 0.48, y: 0.62}],
            'ظ': [{x: 0.55, y: 0.62}, {x: 0.7, y: 0.55}, {x: 0.55, y: 0.48}, {x: 0.4, y: 0.62}, {x: 0.48, y: 0.28}, {x: 0.48, y: 0.62}, {x: 0.62, y: 0.38}],
            'ع': [{x: 0.6, y: 0.38}, {x: 0.5, y: 0.32}, {x: 0.45, y: 0.45}, {x: 0.6, y: 0.58}, {x: 0.45, y: 0.78}, {x: 0.35, y: 0.72}],
            'غ': [{x: 0.6, y: 0.38}, {x: 0.5, y: 0.32}, {x: 0.45, y: 0.45}, {x: 0.6, y: 0.58}, {x: 0.45, y: 0.78}, {x: 0.35, y: 0.72}, {x: 0.52, y: 0.25}],
            'ف': [{x: 0.58, y: 0.48}, {x: 0.68, y: 0.42}, {x: 0.58, y: 0.38}, {x: 0.48, y: 0.52}, {x: 0.3, y: 0.52}, {x: 0.62, y: 0.25}],
            'ق': [{x: 0.58, y: 0.48}, {x: 0.68, y: 0.42}, {x: 0.58, y: 0.38}, {x: 0.48, y: 0.62}, {x: 0.35, y: 0.7}, {x: 0.48, y: 0.25}, {x: 0.58, y: 0.25}],
            'ك': [{x: 0.6, y: 0.28}, {x: 0.6, y: 0.62}, {x: 0.38, y: 0.62}, {x: 0.48, y: 0.48}, {x: 0.52, y: 0.48}],
            'ل': [{x: 0.6, y: 0.25}, {x: 0.6, y: 0.68}, {x: 0.45, y: 0.78}, {x: 0.35, y: 0.68}],
            'م': [{x: 0.6, y: 0.52}, {x: 0.5, y: 0.52}, {x: 0.55, y: 0.45}, {x: 0.6, y: 0.52}, {x: 0.42, y: 0.62}, {x: 0.42, y: 0.85}],
            'ن': [{x: 0.65, y: 0.48}, {x: 0.5, y: 0.72}, {x: 0.35, y: 0.48}, {x: 0.5, y: 0.35}],
            'و': [{x: 0.58, y: 0.48}, {x: 0.68, y: 0.42}, {x: 0.58, y: 0.38}, {x: 0.48, y: 0.62}, {x: 0.35, y: 0.78}],
            'ه': [{x: 0.5, y: 0.32}, {x: 0.35, y: 0.52}, {x: 0.5, y: 0.78}, {x: 0.65, y: 0.52}, {x: 0.5, y: 0.32}],
            'ي': [{x: 0.62, y: 0.4}, {x: 0.5, y: 0.35}, {x: 0.4, y: 0.48}, {x: 0.55, y: 0.68}, {x: 0.4, y: 0.78}, {x: 0.45, y: 0.9}, {x: 0.55, y: 0.9}]
        };

        let visitedCheckpoints = [];
        let userPathLength = 0;
        let lastX = null;
        let lastY = null;
        let validationTimeout = null;

        function getCheckpoints() {
            const text = levels[currentLevelIndex];
            return hijaiyahCheckpoints[text] || [];
        }

        // Populate Hijaiyah Grid
        levels.forEach((char, index) => {
            const btn = document.createElement('button');
            btn.className = 'hij-btn';
            btn.innerText = char;
            btn.onclick = () => selectLevel(index);
            hijaiyahGrid.appendChild(btn);
        });

        // --- SISTEM MENU ---
        function showMenu() {
            successModal.classList.add('hidden-modal');
            menuModal.classList.remove('hidden-modal');
        }

        function selectLevel(index) {
            if (validationTimeout) {
                clearTimeout(validationTimeout);
                validationTimeout = null;
            }
            currentLevelIndex = index;
            visitedCheckpoints = new Array(getCheckpoints().length).fill(false);
            userPathLength = 0;
            lastX = null;
            lastY = null;
            menuModal.classList.add('hidden-modal'); 
            
            setTimeout(() => {
                resizeCanvases();
                displayLevel.innerText = levels[currentLevelIndex];
                statusText.innerText = "Ikuti garis abu-abu dan titik panduan ya...";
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
            toleranceCanvas.width = w; toleranceCanvas.height = h;

            drawLevel();
        }

        // Menghitung bounding box karakter secara terprogram dari logicCtx
        function getCharacterBoundingBox() {
            const w = logicCanvas.width;
            const h = logicCanvas.height;
            const imgData = logicCtx.getImageData(0, 0, w, h).data;
            
            let minX = w, maxX = 0, minY = h, maxY = 0;
            
            // Scan piksel untuk mencari batas koordinat gambar hitam
            for (let y = 0; y < h; y += 4) {
                for (let x = 0; x < w; x += 4) {
                    const idx = (y * w + x) * 4 + 3; // alpha channel
                    if (imgData[idx] > 50) {
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                    }
                }
            }
            
            // Fallback jika tidak terdeteksi
            if (maxX < minX || maxY < minY) {
                return { left: w * 0.35, right: w * 0.65, top: h * 0.25, bottom: h * 0.85, width: w * 0.3, height: h * 0.6 };
            }
            
            return {
                left: minX,
                right: maxX,
                top: minY,
                bottom: maxY,
                width: maxX - minX,
                height: maxY - minY
            };
        }

        // Dapatkan koordinat checkpoint yang sudah dikalibrasi sesuai bounding box karakter
        function getCalibratedCheckpoints() {
            const checkpoints = getCheckpoints();
            const bbox = getCharacterBoundingBox();
            
            const marginX = Math.min(15, bbox.width * 0.1);
            const marginY = Math.min(15, bbox.height * 0.1);
            
            return checkpoints.map(cp => {
                // Normalisasi terhadap batas rancangan awal X [0.35, 0.65] dan Y [0.25, 0.85]
                const normX = (cp.x - 0.35) / (0.65 - 0.35);
                const normY = (cp.y - 0.25) / (0.85 - 0.25);
                
                // Petakan ke bounding box aktual dengan margin
                const calX = bbox.left + marginX + normX * (bbox.width - 2 * marginX);
                const calY = bbox.top + marginY + normY * (bbox.height - 2 * marginY);
                
                return { x: calX, y: calY };
            });
        }

        // Menggambar bulatan checkpoint untuk tujuan debug/verifikasi visual
        function drawDebugCheckpoints() {
            const checkpoints = getCalibratedCheckpoints();
            const w = bgCanvas.width;
            const h = bgCanvas.height;
            
            // 1. Redraw background character to clear old checkpoint circles
            const text = levels[currentLevelIndex];
            const fontSize = Math.max(120, w * 0.7); 
            bgCtx.clearRect(0, 0, w, h);
            bgCtx.font = `bold ${fontSize}px 'Noto Naskh Arabic', 'Fredoka', Arial`;
            bgCtx.textAlign = 'center';
            bgCtx.textBaseline = 'middle';
            bgCtx.fillStyle = '#e5e7eb'; 
            bgCtx.fillText(text, w/2, h/2 - (fontSize * 0.03)); 

            // 2. Draw circles
            checkpoints.forEach((cp, idx) => {
                const cx = cp.x;
                const cy = cp.y;
                const r = idx === 0 ? 15 : 12;
                
                bgCtx.beginPath();
                bgCtx.arc(cx, cy, r, 0, Math.PI * 2);
                
                if (visitedCheckpoints[idx]) {
                    bgCtx.fillStyle = '#4ade80'; // Visited: Hijau
                } else {
                    bgCtx.fillStyle = '#f97316'; // Unvisited: Orange
                }
                bgCtx.fill();
                
                bgCtx.strokeStyle = '#ffffff';
                bgCtx.lineWidth = 3;
                bgCtx.stroke();
                
                bgCtx.fillStyle = '#ffffff';
                bgCtx.font = `bold ${idx === 0 ? '11px' : '10px'} Fredoka, Arial`;
                bgCtx.textAlign = 'center';
                bgCtx.textBaseline = 'middle';
                bgCtx.fillText(idx === 0 ? '▶' : idx + 1, cx, cy);
            });
        }

        function drawLevel() {
            const text = levels[currentLevelIndex];
            const w = drawCanvas.width;
            const h = drawCanvas.height;
            const fontSize = Math.max(120, w * 0.7); 

            // 1. Background (Visual)
            bgCtx.clearRect(0, 0, w, h);
            bgCtx.font = `bold ${fontSize}px 'Noto Naskh Arabic', 'Fredoka', Arial`;
            bgCtx.textAlign = 'center';
            bgCtx.textBaseline = 'middle';
            bgCtx.fillStyle = '#e5e7eb'; 
            bgCtx.fillText(text, w/2, h/2 - (fontSize * 0.03)); 

            // 2. Logic (Hitam)
            logicCtx.clearRect(0, 0, w, h);
            logicCtx.font = `bold ${fontSize}px 'Noto Naskh Arabic', 'Fredoka', Arial`; 
            logicCtx.textAlign = 'center';
            logicCtx.textBaseline = 'middle';
            logicCtx.fillStyle = '#000000';
            logicCtx.fillText(text, w/2, h/2 - (fontSize * 0.03));

            // 2b. Tolerance (Hitam tebal + 15px margin toleransi pinggiran)
            toleranceCtx.clearRect(0, 0, w, h);
            toleranceCtx.font = logicCtx.font;
            toleranceCtx.textAlign = 'center';
            toleranceCtx.textBaseline = 'middle';
            toleranceCtx.fillStyle = '#000000';
            toleranceCtx.fillText(text, w/2, h/2 - (fontSize * 0.03));
            toleranceCtx.strokeStyle = '#000000';
            toleranceCtx.lineWidth = 16; // 8px radius toleransi keluar garis
            toleranceCtx.lineCap = 'round';
            toleranceCtx.lineJoin = 'round';
            toleranceCtx.strokeText(text, w/2, h/2 - (fontSize * 0.03));

            // Reset Brush
            drawCtx.clearRect(0, 0, w, h);
            drawCtx.lineCap = 'round';
            drawCtx.lineJoin = 'round';
            drawCtx.strokeStyle = '#8b5cf6'; // purple stroke
            drawCtx.lineWidth = Math.max(30, w * 0.075); 

            // Draw Checkpoint Dots jika mode debug aktif (?debug=1)
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('debug') === '1') {
                drawDebugCheckpoints();
            }
        }

        // Estimasi panjang alur ideal template dari koordinat checkpoints yang telah dikalibrasi
        function getIdealPathLength() {
            const checkpoints = getCalibratedCheckpoints();
            if (checkpoints.length < 2) return 0;
            let len = 0;
            for (let i = 0; i < checkpoints.length - 1; i++) {
                const cp1 = checkpoints[i];
                const cp2 = checkpoints[i+1];
                const dx = cp2.x - cp1.x;
                const dy = cp2.y - cp1.y;
                len += Math.sqrt(dx * dx + dy * dy);
            }
            return len;
        }

        window.addEventListener('resize', () => setTimeout(resizeCanvases, 200));

        // --- DRAWING SYSTEM ---
        let isDrawing = false;

        // Hitung jarak terpendek dari titik checkpoint ke segmen garis coretan murid
        function getDistanceToSegment(px, py, x1, y1, x2, y2) {
            const A = px - x1;
            const B = py - y1;
            const C = x2 - x1;
            const D = y2 - y1;

            const dot = A * C + B * D;
            const lenSq = C * C + D * D;
            let param = -1;
            if (lenSq !== 0) {
                param = dot / lenSq;
            }

            let xx, yy;

            if (param < 0) {
                xx = x1;
                yy = y1;
            } else if (param > 1) {
                xx = x2;
                yy = y2;
            } else {
                xx = x1 + param * C;
                yy = y1 + param * D;
            }

            const dx = px - xx;
            const dy = py - yy;
            return Math.sqrt(dx * dx + dy * dy);
        }

        function checkCheckpointDistance(x, y) {
            const checkpoints = getCalibratedCheckpoints();
            const w = drawCanvas.width;
            const tolerance = Math.max(35, w * 0.08);
            
            let updated = false;
            checkpoints.forEach((cp, idx) => {
                if (visitedCheckpoints[idx]) return;
                
                let dist;
                if (lastX !== null && lastY !== null) {
                    dist = getDistanceToSegment(cp.x, cp.y, lastX, lastY, x, y);
                } else {
                    const dx = x - cp.x;
                    const dy = y - cp.y;
                    dist = Math.sqrt(dx * dx + dy * dy);
                }
                
                if (dist < tolerance) {
                    visitedCheckpoints[idx] = true;
                    updated = true;
                }
            });
            
            if (updated) {
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.get('debug') === '1') {
                    drawDebugCheckpoints();
                }
            }
        }

        function startDraw(e) {
            isDrawing = true;
            // Batalkan timeout validasi otomatis saat murid mulai menulis kembali
            if (validationTimeout) {
                clearTimeout(validationTimeout);
                validationTimeout = null;
            }

            const rect = drawCanvas.getBoundingClientRect();
            let clientX = e.type.includes('touch') ? e.touches[0].clientX : e.clientX;
            let clientY = e.type.includes('touch') ? e.touches[0].clientY : e.clientY;
            const x = clientX - rect.left;
            const y = clientY - rect.top;
            
            lastX = x;
            lastY = y;

            checkCheckpointDistance(x, y);
            draw(e);
        }

        function stopDraw() { 
            if (isDrawing) { 
                isDrawing = false; 
                drawCtx.beginPath(); 
                lastX = null;
                lastY = null;
                
                // Mulai timer validasi otomatis setelah 1.5 detik diam
                if (validationTimeout) clearTimeout(validationTimeout);
                validationTimeout = setTimeout(() => {
                    validateDrawing(true); // true = auto-triggered
                }, 1500);
            } 
        }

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

            // Akumulasi panjang coretan pointer
            if (lastX !== null && lastY !== null) {
                const dx = x - lastX;
                const dy = y - lastY;
                userPathLength += Math.sqrt(dx * dx + dy * dy);
            }
            lastX = x;
            lastY = y;

            checkCheckpointDistance(x, y);
        }

        // Memicu validasi manual tanpa menunggu timeout 1.5 detik
        function checkAnswerNow() {
            if (validationTimeout) {
                clearTimeout(validationTimeout);
                validationTimeout = null;
            }
            validateDrawing(false); // false = manual trigger
        }

        // --- VALIDASI ---
        function validateDrawing(isAuto = false) {
            const w = drawCanvas.width;
            const h = drawCanvas.height;
            const userImg = drawCtx.getImageData(0, 0, w, h).data;
            const logicImg = logicCtx.getImageData(0, 0, w, h).data;
            const toleranceImg = toleranceCtx.getImageData(0, 0, w, h).data;

            let hits = 0; 
            let misses = 0; 
            let targetArea = 0; 
            let totalUserPixels = 0;

            for (let i = 3; i < userImg.length; i += 16) {
                const isTarget = logicImg[i] > 100; 
                if (isTarget) targetArea++;
                
                const isUserDrawn = userImg[i] > 50; 
                if (isUserDrawn) {
                    totalUserPixels++;
                    const isWithinTolerance = toleranceImg[i] > 100;
                    if (isTarget) {
                        hits++;
                    }
                    if (!isWithinTolerance) {
                        misses++; // Coretan keluar jalur melewati batas toleransi
                    }
                }
            }

            if (totalUserPixels === 0) return;

            const onCoverage = hits / targetArea;
            const offCoverage = totalUserPixels > 0 ? (misses / totalUserPixels) : 0;

            const checkpoints = getCheckpoints();
            const allCheckpointsVisited = checkpoints.every((_, idx) => visitedCheckpoints[idx] === true);
            const idealPathLength = getIdealPathLength();

            const isPathLengthValid = idealPathLength === 0 || userPathLength >= 0.6 * idealPathLength;
            const isCoverageValid = onCoverage >= 0.70; // Untuk hijaiyah kita gunakan 70% threshold
            const isLeakageValid = offCoverage <= 0.15;

            // Logs untuk debugging/kalibrasi di console developer sesuai instruksi USER
            console.log({
              onCoverage: onCoverage,
              offCoverage: offCoverage,
              userPathLength: userPathLength,
              idealPathLength: idealPathLength,
              pathLengthRatio: idealPathLength > 0 ? (userPathLength / idealPathLength) : 0,
              nextCheckpointIndex: visitedCheckpoints.filter(v => v).length,
              totalCheckpoints: checkpoints.length,
              hasil_akhir: (allCheckpointsVisited && isPathLengthValid && isCoverageValid && isLeakageValid)
            });

            // Evaluasi keberhasilan menulis
            if (allCheckpointsVisited && isPathLengthValid && isCoverageValid && isLeakageValid) {
                statusText.innerText = "Sempurna!";
                statusText.style.color = "#22c55e"; 
                saveScoreToServer('Hijaiyah ' + levels[currentLevelIndex], 3); 
                showSuccess();
            } else {
                if (isAuto) {
                    // Validasi otomatis (jeda timeout): gunakan kalimat netral agar tidak mematahkan semangat murid
                    if (!isLeakageValid) {
                        statusText.innerText = "Keluar garis! Coba pelan-pelan.";
                        statusText.style.color = "#ef4444";
                    } else {
                        statusText.innerText = "Belum lengkap, lanjutkan menulis ✍️";
                        statusText.style.color = "#fbbf24";
                    }
                } else {
                    // Validasi manual (tombol Cek Jawaban): beri petunjuk detail
                    if (!allCheckpointsVisited) {
                        statusText.innerText = "Ikuti petunjuk titik panduan huruf ya! 🕌";
                        statusText.style.color = "#fbbf24";
                    } else if (!isPathLengthValid) {
                        statusText.innerText = "Coretannya kurang panjang, gambar yang lengkap ya! ✍️";
                        statusText.style.color = "#fbbf24";
                    } else if (!isLeakageValid) {
                        statusText.innerText = "Keluar garis! Coba pelan-pelan.";
                        statusText.style.color = "#ef4444";
                    } else if (!isCoverageValid) {
                        statusText.innerText = "Ayo penuhi warnanya!";
                        statusText.style.color = "#fbbf24";
                    } else {
                        statusText.innerText = "Belum lengkap, lanjutkan menulis ✍️";
                        statusText.style.color = "#fbbf24";
                    }
                }
            }
        }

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
            })
            .catch(error => console.error('Error saving score:', error));
        }

        function showSuccess() { successModal.classList.remove('hidden-modal'); }

        function nextLevel() {
            if (validationTimeout) {
                clearTimeout(validationTimeout);
                validationTimeout = null;
            }
            currentLevelIndex++;
            if (currentLevelIndex >= levels.length) currentLevelIndex = 0;
            visitedCheckpoints = new Array(getCheckpoints().length).fill(false);
            userPathLength = 0;
            lastX = null;
            lastY = null;
            successModal.classList.add('hidden-modal');
            selectLevel(currentLevelIndex);
        }

        function resetLevel() {
            if (validationTimeout) {
                clearTimeout(validationTimeout);
                validationTimeout = null;
            }
            drawCtx.clearRect(0, 0, drawCanvas.width, drawCanvas.height);
            visitedCheckpoints = new Array(getCheckpoints().length).fill(false);
            userPathLength = 0;
            lastX = null;
            lastY = null;
            drawLevel();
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
        
        window.onload = function() {
            showMenu();
        }
    </script>
</body>
</html>
