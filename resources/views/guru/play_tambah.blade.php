<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Berhitung Ceria: {{ $student->name }} - TulisAsik</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700;900&display=swap" rel="stylesheet">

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

        @keyframes success-bounce {
            0%, 100% { transform: translateY(0) scale(1); }
            30% { transform: translateY(-24px) scale(1.1); }
            50% { transform: translateY(0) scale(0.9); }
            70% { transform: translateY(-8px) scale(1.03); }
        }
        .success-bounce-animate {
            animation: success-bounce 0.6s ease-out;
        }

        .bubble-btn {
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }
        .bubble-btn:hover {
            /* scale-up effect removed */
        }
        .bubble-btn:active {
            /* scale-down effect removed */
        }

        .level-card {
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .level-card:hover {
            transform: scale(1.05) translateY(-5px);
        }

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
            border: 8px solid #4ade80;
            box-shadow: 0 10px 0px #22c55e, 0 20px 30px rgba(0,0,0,0.15);
            animation: popUp 0.4s ease-out;
        }
        @keyframes popUp { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .btn-action {
            color: white; border: none; padding: 12px 24px;
            font-size: 18px; border-radius: 50px; cursor: pointer;
            font-weight: bold; font-family: 'Fredoka', sans-serif;
            transition: transform 0.1s, box-shadow 0.1s;
        }
        .btn-action:active { transform: translateY(4px); box-shadow: none !important; }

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
            #levelSelectArea {
                gap: 8px !important;
            }
            .level-card {
                padding: 10px 16px !important;
                border-radius: 20px !important;
            }
            .level-card .text-3xl {
                font-size: 24px !important;
            }
            .level-card h3 {
                font-size: 16px !important;
            }
            
            #gamePlayArea {
                padding: 10px 16px !important;
                gap: 8px !important;
                border-radius: 20px !important;
            }
            .game-title {
                font-size: 20px !important;
                margin-bottom: 8px !important;
            }
            #box1, #box2 {
                min-height: 48px !important;
                padding: 4px 8px !important;
                border-width: 3px !important;
            }
            #box1 span, #box2 span {
                font-size: 20px !important;
            }
            #numLabel1, #numLabel2 {
                width: 28px !important;
                height: 28px !important;
                font-size: 13px !important;
            }
            .text-2xl.font-black.text-emerald-500 {
                font-size: 18px !important;
                margin-top: -6px !important;
                margin-bottom: -6px !important;
            }
            #answerBox {
                width: 48px !important;
                height: 48px !important;
                font-size: 22px !important;
                border-width: 3px !important;
            }
            .bubble-btn {
                padding-top: 8px !important;
                padding-bottom: 8px !important;
                font-size: 20px !important;
                border-bottom-width: 4px !important;
            }
            
            /* Responsive styles for success modal in short viewport */
            .modal-content {
                padding: 16px 20px !important;
                border-radius: 24px !important;
                border-width: 6px !important;
                box-shadow: 0 6px 0px #22c55e, 0 10px 20px rgba(0,0,0,0.15) !important;
            }
            .text-hore {
                font-size: 36px !important;
                -webkit-text-stroke: 1.5px #15803d !important;
                margin: 4px 0 !important;
            }
            #modalStars span {
                font-size: 42px !important;
            }
            .btn-action {
                padding: 8px 20px !important;
                font-size: 14px !important;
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

    <!-- MAIN GAME LAYOUT -->
    <div class="relative z-10 flex flex-col items-center justify-center w-full max-w-lg px-4 py-4">
        
        <!-- Info Siswa -->
        <div class="mb-2 px-4 py-1 bg-white/30 rounded-full backdrop-blur-sm border border-white/50 text-white font-bold text-sm">
            Siswa: {{ $student->name }}
        </div>

        <!-- Judul Level / Mode -->
        <h2 class="game-title text-center font-black text-2xl md:text-3xl text-white mb-4">
            Berhitung Ceria: <span id="levelTitle" style="text-decoration: underline decoration-yellow-400;">Pilih Level</span>
        </h2>

        <!-- GAMEPLAY BOX (Hidden initially, shown after level selection) -->
        <div id="gamePlayArea" class="hidden w-full bg-white rounded-3xl border-6 border-emerald-400 p-3 sm:p-6 shadow-xl flex flex-col items-center gap-3 sm:gap-4">
            <!-- Progress Bar & Indicator -->
            <div class="w-full flex justify-between items-center text-gray-500 font-bold text-xs sm:text-sm">
                <span id="questionNum">Soal: 1 / 5</span>
                <div class="flex gap-1" id="heartContainer">
                    <!-- Tracks progress / first tries -->
                </div>
            </div>

            <!-- Progress Bar Visual -->
            <div class="w-full bg-gray-100 rounded-full h-2 sm:h-3 overflow-hidden border border-gray-200">
                <div id="progressBar" class="bg-emerald-400 h-full transition-all duration-300" style="width: 20%;"></div>
            </div>

            <!-- Visual Equation Container -->
            <div class="w-full flex flex-col gap-3 sm:gap-4 mt-1 sm:mt-2">
                <!-- Visual Box 1 -->
                <div class="flex items-center gap-2">
                    <div class="flex-1 flex flex-wrap gap-1 sm:gap-2 justify-center items-center p-2 sm:p-3 bg-amber-50 rounded-2xl border-4 border-amber-300 min-h-[60px] sm:min-h-[80px]" id="box1">
                        <!-- Emojis count 1 -->
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-amber-200 flex items-center justify-center text-sm sm:text-xl font-bold text-amber-800 shrink-0" id="numLabel1">3</div>
                </div>

                <!-- Operator Plus -->
                <div class="text-center text-2xl sm:text-4xl font-black text-emerald-500 my-[-8px] sm:my-[-5px]">+</div>

                <!-- Visual Box 2 -->
                <div class="flex items-center gap-2">
                    <div class="flex-1 flex flex-wrap gap-1 sm:gap-2 justify-center items-center p-2 sm:p-3 bg-amber-50 rounded-2xl border-4 border-amber-300 min-h-[60px] sm:min-h-[80px]" id="box2">
                        <!-- Emojis count 2 -->
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-amber-200 flex items-center justify-center text-sm sm:text-xl font-bold text-amber-800 shrink-0" id="numLabel2">2</div>
                </div>

                <!-- Operator Equal and Result Question Mark -->
                <div class="flex items-center justify-center gap-3 sm:gap-4 mt-1 sm:mt-2 border-t-2 border-dashed border-gray-100 pt-2 sm:pt-3">
                    <span class="text-2xl sm:text-4xl font-black text-emerald-500">=</span>
                    <div class="w-14 h-14 sm:w-20 sm:h-20 bg-emerald-50 rounded-2xl border-4 border-dashed border-emerald-400 flex items-center justify-center text-2xl sm:text-4xl font-extrabold text-emerald-500 shrink-0" id="answerBox">?</div>
                </div>
            </div>

            <!-- Subtitle Count Hint -->
            <p class="text-center text-[10px] sm:text-xs text-gray-400 font-bold">Hitung semua buah/hewan di atas ya! 👆</p>

            <!-- Multiple Choice Answers -->
            <div class="w-full grid grid-cols-3 gap-2 sm:gap-3 mt-1" id="optionsContainer">
                <button class="bubble-btn py-2 sm:py-4 rounded-2xl text-2xl sm:text-3xl font-black text-white bg-blue-400 border-b-8 border-blue-600 shadow-md">4</button>
                <button class="bubble-btn py-2 sm:py-4 rounded-2xl text-2xl sm:text-3xl font-black text-white bg-pink-400 border-b-8 border-pink-600 shadow-md">5</button>
                <button class="bubble-btn py-2 sm:py-4 rounded-2xl text-2xl sm:text-3xl font-black text-white bg-purple-400 border-b-8 border-purple-600 shadow-md">6</button>
            </div>
        </div>

        <!-- LEVEL SELECT AREA (Shown initially) -->
        <div id="levelSelectArea" class="w-full flex flex-col gap-3 sm:gap-4">
            
            <!-- Easy -->
            <div onclick="startGame('Mudah')" class="level-card bg-gradient-to-r from-emerald-400 to-green-500 border-4 border-white p-3 sm:p-5 rounded-3xl shadow-[0_6px_0_rgba(16,185,129,0.8)] sm:shadow-[0_8px_0_rgba(16,185,129,0.8)] cursor-pointer text-white flex items-center gap-3 sm:gap-4">
                <div class="text-3xl sm:text-5xl shrink-0">🐱</div>
                <div>
                    <h3 class="text-lg sm:text-2xl font-black tracking-wide leading-tight">Tingkat Mudah</h3>
                    <p class="text-[10px] sm:text-xs font-bold opacity-90 mt-0.5">Tambah-tambahan angka kecil (Hasil s/d 5)</p>
                </div>
            </div>

            <!-- Medium -->
            <div onclick="startGame('Sedang')" class="level-card bg-gradient-to-r from-amber-400 to-orange-500 border-4 border-white p-3 sm:p-5 rounded-3xl shadow-[0_6px_0_rgba(245,158,11,0.8)] sm:shadow-[0_8px_0_rgba(245,158,11,0.8)] cursor-pointer text-white flex items-center gap-3 sm:gap-4">
                <div class="text-3xl sm:text-5xl shrink-0">🍉</div>
                <div>
                    <h3 class="text-lg sm:text-2xl font-black tracking-wide leading-tight">Tingkat Sedang</h3>
                    <p class="text-[10px] sm:text-xs font-bold opacity-90 mt-0.5">Tambah-tambahan seru (Hasil s/d 10)</p>
                </div>
            </div>

            <!-- Hard -->
            <div onclick="startGame('Sukar')" class="level-card bg-gradient-to-r from-pink-400 to-red-500 border-4 border-white p-3 sm:p-5 rounded-3xl shadow-[0_6px_0_rgba(244,63,94,0.8)] sm:shadow-[0_8px_0_rgba(244,63,94,0.8)] cursor-pointer text-white flex items-center gap-3 sm:gap-4">
                <div class="text-3xl sm:text-5xl shrink-0">🦁</div>
                <div>
                    <h3 class="text-lg sm:text-2xl font-black tracking-wide leading-tight">Tingkat Sukar</h3>
                    <p class="text-[10px] sm:text-xs font-bold opacity-90 mt-0.5">Tantangan berhitung (Hasil s/d 20)</p>
                </div>
            </div>

        </div>

    </div>

    <!-- Modal Sukses Akhir Level -->
    <div id="successModal" class="modal-overlay hidden-modal">
        <div class="modal-content">
            <div class="text-7xl mb-2" id="modalStars">⭐⭐⭐</div>
            <h2 class="text-hore">Hore!</h2>
            <p class="mb-4 text-gray-600 font-bold" id="modalMessage">Kamu hebat sekali!</p>
            <div class="flex flex-col gap-2">
                <button class="btn-action w-full py-3 text-lg" style="background: #10b981; box-shadow: 0 4px #047857;" onclick="restartGame()">Main Lagi 🔄</button>
                <button class="btn-action w-full py-3 text-lg" style="background: #3b82f6; box-shadow: 0 4px #1d4ed8;" onclick="backToHub()">Ganti Permainan 🏠</button>
            </div>
        </div>
    </div>

    <script>
        // --- DATA ---
        const currentStudentId = @json($student->id);

        const emojis = {
            animals: ['🐶', '🐱', '🐰', '🦁', '🐸', '🐼', '🐵', '🦊', '🐻', '🐨', '🐷', '🐯'],
            fruits: ['🍎', '🍌', '🍓', '🍉', '🍊', '🍇', '🍒', '🍍', '🥝', '🍑', '🍐', '🍋']
        };

        let currentLevel = ''; // 'Mudah', 'Sedang', 'Sukar'
        let currentQuestion = 1;
        let num1 = 0;
        let num2 = 0;
        let correctAnswers = 0;
        let firstTryCorrect = 0; // tracking for stars calculation
        let isFirstTryForCurrentQuestion = true;

        // --- DOM Elements ---
        const levelSelectArea = document.getElementById('levelSelectArea');
        const gamePlayArea = document.getElementById('gamePlayArea');
        const levelTitle = document.getElementById('levelTitle');
        const questionNum = document.getElementById('questionNum');
        const progressBar = document.getElementById('progressBar');
        const box1 = document.getElementById('box1');
        const box2 = document.getElementById('box2');
        const numLabel1 = document.getElementById('numLabel1');
        const numLabel2 = document.getElementById('numLabel2');
        const answerBox = document.getElementById('answerBox');
        const optionsContainer = document.getElementById('optionsContainer');
        const heartContainer = document.getElementById('heartContainer');
        
        const successModal = document.getElementById('successModal');
        const modalStars = document.getElementById('modalStars');
        const modalMessage = document.getElementById('modalMessage');

        // --- GAME CONTROLS ---
        function startGame(level) {
            currentLevel = level;
            currentQuestion = 1;
            correctAnswers = 0;
            firstTryCorrect = 0;
            
            levelSelectArea.classList.add('hidden');
            gamePlayArea.classList.remove('hidden');
            
            levelTitle.innerText = "Level " + level;
            
            setupQuestion();
        }

        function setupQuestion() {
            isFirstTryForCurrentQuestion = true;
            answerBox.innerText = '?';
            answerBox.className = 'w-20 h-20 bg-emerald-50 rounded-2xl border-4 border-dashed border-emerald-400 flex items-center justify-center text-4xl font-extrabold text-emerald-500';
            
            // Generate numbers based on level
            let maxTotal = 5;
            if (currentLevel === 'Sedang') maxTotal = 10;
            if (currentLevel === 'Sukar') maxTotal = 20;

            // Generate num1 and num2
            if (currentLevel === 'Mudah') {
                num1 = Math.floor(Math.random() * 3) + 1; // 1-3
                num2 = Math.floor(Math.random() * (maxTotal - num1)) + 1; // ensures num1 + num2 <= 5
            } else if (currentLevel === 'Sedang') {
                num1 = Math.floor(Math.random() * 5) + 1; // 1-5
                num2 = Math.floor(Math.random() * 5) + 1; // 1-5 (ensures sum <= 10)
            } else { // Sukar (hasil 11-20)
                num1 = Math.floor(Math.random() * 8) + 3; // 3-10
                num2 = Math.floor(Math.random() * (20 - 10)) + (11 - num1); // ensures 11 <= num1 + num2 <= 20
                if (num2 <= 0) num2 = Math.floor(Math.random() * 7) + 3; 
            }

            const correctAnswer = num1 + num2;

            // Pick a random category & emoji
            const isFruit = Math.random() > 0.5;
            const category = isFruit ? emojis.fruits : emojis.animals;
            const itemEmoji = category[Math.floor(Math.random() * category.length)];

            // Fill boxes
            box1.innerHTML = '';
            for (let i = 0; i < num1; i++) {
                box1.innerHTML += `<span class="text-3xl animate-bounce-slow" style="animation-delay: ${i * 0.1}s">${itemEmoji}</span>`;
            }
            numLabel1.innerText = num1;

            box2.innerHTML = '';
            for (let i = 0; i < num2; i++) {
                box2.innerHTML += `<span class="text-3xl animate-bounce-slow" style="animation-delay: ${i * 0.15}s">${itemEmoji}</span>`;
            }
            numLabel2.innerText = num2;

            // Update Progress Bar
            questionNum.innerText = `Soal: ${currentQuestion} / 5`;
            progressBar.style.width = `${(currentQuestion / 5) * 100}%`;

            // Draw Stars tracking indicators
            heartContainer.innerHTML = '';
            for (let i = 1; i <= 5; i++) {
                if (i < currentQuestion) {
                    heartContainer.innerHTML += '<span class="text-sm">⭐</span>';
                } else {
                    heartContainer.innerHTML += '<span class="text-sm opacity-30">⭐</span>';
                }
            }

            // Generate multiple choice options
            let options = [correctAnswer];
            while (options.length < 3) {
                let offset = Math.floor(Math.random() * 5) - 2; // -2 to +2
                let fakeAns = correctAnswer + offset;
                if (fakeAns > 0 && fakeAns !== correctAnswer && !options.includes(fakeAns)) {
                    options.push(fakeAns);
                }
            }

            // Shuffle options
            options.sort(() => Math.random() - 0.5);

            // Render options
            optionsContainer.innerHTML = '';
            const colors = [
                { bg: 'bg-blue-500 hover:bg-blue-400', border: 'border-blue-700', active: 'shadow-[0_2px_0_#1d4ed8]' },
                { bg: 'bg-pink-500 hover:bg-pink-400', border: 'border-pink-700', active: 'shadow-[0_2px_0_#be185d]' },
                { bg: 'bg-purple-500 hover:bg-purple-400', border: 'border-purple-700', active: 'shadow-[0_2px_0_#6d28d9]' }
            ];

            options.forEach((opt, idx) => {
                const col = colors[idx % colors.length];
                const btn = document.createElement('button');
                btn.className = `bubble-btn py-4 rounded-3xl text-3xl font-black text-white ${col.bg} border-b-8 ${col.border} shadow-lg`;
                btn.innerText = opt;
                btn.onclick = () => selectOption(btn, opt, correctAnswer);
                optionsContainer.appendChild(btn);
            });
        }

        function playCorrectSound() {
            const audio = new Audio('/sounds/ting.mp3');
            audio.play().catch(err => {
                console.warn("Autoplay block atau gagal memainkan audio ting.mp3:", err);
            });
        }

        function playIncorrectSynth() {
            try {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) return;
                const audioCtx = new AudioContextClass();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();

                oscillator.type = 'triangle'; // friendly soft wave
                oscillator.frequency.setValueAtTime(150, audioCtx.currentTime); // 150 Hz
                oscillator.frequency.exponentialRampToValueAtTime(110, audioCtx.currentTime + 0.15); // slide down to 110 Hz

                gainNode.gain.setValueAtTime(0.15, audioCtx.currentTime); // soft volume
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.15); // fast decay

                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);

                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.15);
            } catch (e) {
                console.warn("Gagal memainkan nada sintetis salah:", e);
            }
        }

        function selectOption(btn, selected, correct) {
            if (selected === correct) {
                // Correct!
                btn.classList.remove(
                    'bg-blue-500', 'bg-pink-500', 'bg-purple-500', 
                    'hover:bg-blue-400', 'hover:bg-pink-400', 'hover:bg-purple-400',
                    'border-blue-700', 'border-pink-700', 'border-purple-700', 'shadow-lg'
                );
                btn.classList.add('bg-green-500', 'border-green-700', 'shadow-md', 'pointer-events-none');
                btn.innerText = selected + ' ✔';

                answerBox.innerText = correct;
                answerBox.className = 'w-20 h-20 bg-green-100 rounded-2xl border-4 border-green-500 flex items-center justify-center text-4xl font-extrabold text-green-600 transition-all duration-200';
                
                // Fade out and disable all other (incorrect) buttons without removing them
                Array.from(optionsContainer.children).forEach(b => {
                    b.disabled = true;
                    b.classList.add('pointer-events-none');
                    if (b !== btn) {
                        b.classList.add('opacity-30');
                        b.classList.remove('shadow-lg');
                    }
                });
                
                if (isFirstTryForCurrentQuestion) {
                    firstTryCorrect++;
                }

                // Play Audio
                playCorrectSound();

                // Trigger staggered bounce on animal/fruit emojis
                const allEmojis = [...box1.querySelectorAll('span'), ...box2.querySelectorAll('span')];
                allEmojis.forEach((span, idx) => {
                    span.classList.remove('animate-bounce-slow');
                    // Force reflow
                    span.offsetHeight;
                    span.style.animationDelay = `${idx * 0.08}s`;
                    span.classList.add('success-bounce-animate');
                });

                setTimeout(() => {
                    if (currentQuestion < 5) {
                        currentQuestion++;
                        setupQuestion();
                    } else {
                        endGame();
                    }
                }, 1200);
            } else {
                // Incorrect!
                // Fade out and disable only this clicked incorrect button (keep original color, just reduce opacity and shadow)
                btn.classList.remove('shadow-lg', 'hover:bg-blue-400', 'hover:bg-pink-400', 'hover:bg-purple-400');
                btn.classList.add('shadow-none', 'opacity-30', 'cursor-not-allowed', 'pointer-events-none');
                btn.disabled = true;
                isFirstTryForCurrentQuestion = false;

                // Play Incorrect Synth Audio
                playIncorrectSynth();
            }
        }

        function endGame() {
            // Calculate Stars
            let stars = 1;
            if (firstTryCorrect === 5) {
                stars = 3;
            } else if (firstTryCorrect >= 3) {
                stars = 2;
            }

            // Set success modal contents
            let starString = '';
            for (let i = 0; i < 3; i++) {
                if (i < stars) starString += '⭐';
                else starString += '🔘';
            }
            // Replace with active/inactive stars
            modalStars.innerHTML = '';
            for (let i = 0; i < 3; i++) {
                if (i < stars) {
                    modalStars.innerHTML += '<span class="text-yellow-400 font-extrabold text-5xl md:text-7xl drop-shadow-md animate-bounce-slow" style="animation-delay:' + (i * 0.2) + 's">⭐</span>';
                } else {
                    modalStars.innerHTML += '<span class="text-gray-300 font-extrabold text-5xl md:text-7xl opacity-40">⭐</span>';
                }
            }

            if (stars === 3) {
                modalMessage.innerText = `Luar biasa! Kamu menjawab semua dengan benar pada percobaan pertama! 🏆`;
            } else if (stars === 2) {
                modalMessage.innerText = `Bagus sekali! Kamu menjawab ${firstTryCorrect} soal dengan benar pada percobaan pertama! 👍`;
            } else {
                modalMessage.innerText = `Hebat! Terus berlatih berhitung agar semakin jago ya! 💪`;
            }

            // Save Score to server
            saveScoreToServer('Berhitung ' + currentLevel, stars);

            // Show Modal
            successModal.classList.remove('hidden-modal');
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

        function restartGame() {
            successModal.classList.add('hidden-modal');
            startGame(currentLevel);
        }

        function backToHub() {
            window.location.href = "{{ route('game.play', $student->id) }}";
        }
    </script>
</body>
</html>
