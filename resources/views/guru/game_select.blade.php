<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
	<title>Pilih Game: {{ $student->name }} - TulisAsik</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700;900&display=swap" rel="stylesheet">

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

		.game-card {
			transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
			cursor: pointer;
		}
		.game-card:hover {
			transform: scale(1.08) translateY(-5px);
		}
		.game-card:active {
			transform: scale(0.95);
		}

		h2 {
			color: white;
			text-shadow: 3px 3px 0px rgba(0, 0, 0, 0.15);
		}
		p.sub-title {
			color: #fef08a;
			text-shadow: 2px 2px 0px rgba(0, 0, 0, 0.1);
		}
	</style>
</head>
<body class="bg-sky-300 w-full h-screen relative select-none flex flex-col justify-center items-center">

	<!-- Tombol Kembali -->
	<a href="{{ $student->id === 'guest' ? route('guru.dashboard') : route('guru.kelas.detail', $student->class_id) }}" class="absolute top-4 left-4 z-50 bg-white hover:bg-gray-50 p-3 rounded-full shadow-lg border-4 border-white ring-2 ring-blue-200 transition-all hover:scale-110 active:scale-95 group">
		<svg class="w-6 h-6 md:w-8 md:h-8 text-blue-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
		</svg>
	</a>

	<!-- Hiasan Matahari -->
	<div class="absolute top-2 right-2 animate-bounce-slow z-0 pointer-events-none">
		<svg class="w-16 h-16 md:w-24 md:h-24 drop-shadow-lg" viewBox="0 0 24 24" fill="#FACC15" stroke="#FACC15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
			<circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path>
			<path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path>
			<path d="M2 12h2"></path><path d="M20 12h2"></path>
			<path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path>
		</svg>
	</div>

	<!-- Hiasan Rumput/Taman di Bawah -->
	<div class="absolute bottom-0 w-full h-24 bg-green-400 rounded-t-[40px] border-t-8 border-green-500 shadow-inner z-0 pointer-events-none"></div>

	<!-- Main Container -->
	<div class="relative z-10 flex flex-col items-center justify-center w-full max-w-4xl px-6 pb-12">
		
		<!-- Info Siswa & Header -->
		<div class="mb-2 px-6 py-2 bg-white/30 rounded-full backdrop-blur-sm border border-white/50 text-white font-extrabold text-lg md:text-xl shadow-sm tracking-wide">
			{{ $student->id === 'guest' ? '🧑‍🎓' : ($student->gender == 'L' ? '👦🏻' : '👧🏻') }} Halo, <span class="text-yellow-200 underline decoration-wavy">{{ $student->name }}</span>!
		</div>
		
		<h2 class="text-3xl md:text-5xl font-black text-center mb-1">Pilih Permainan Ceria</h2>
		<p class="sub-title text-center text-sm md:text-lg font-bold mb-8">Ayo belajar sambil bermain dan kumpulkan banyak bintang! ⭐</p>

		<!-- Grid Menu Game -->
		<div class="grid grid-cols-2 gap-3 sm:gap-4 md:gap-6 w-full max-w-3xl">
			
			<!-- Card 1: Menulis Angka -->
			<div onclick="window.location.href='{{ route('game.play.angka', $student->id) }}'" 
				 class="game-card bg-gradient-to-br from-amber-400 to-orange-500 rounded-3xl p-3 sm:p-5 md:p-8 flex flex-col items-center text-center shadow-[0_6px_0_#c2410c] sm:shadow-[0_12px_0_#c2410c] border-4 border-white text-white">
				<div class="text-3xl sm:text-5xl md:text-7xl mb-2 md:mb-4 drop-shadow-md animate-bounce-slow">🔢</div>
				<h3 class="font-black text-xs sm:text-lg md:text-2xl tracking-wide">MENULIS ANGKA</h3>
				<p class="text-[9px] sm:text-xs md:text-sm font-bold opacity-90 mt-1 md:mt-2 leading-tight">Belajar menulis angka 0 sampai 9</p>
			</div>

			<!-- Card 2: Menulis Huruf A-Z -->
			<div onclick="window.location.href='{{ route('game.play.huruf', $student->id) }}'" 
				 class="game-card bg-gradient-to-br from-sky-400 to-blue-600 rounded-3xl p-3 sm:p-5 md:p-8 flex flex-col items-center text-center shadow-[0_6px_0_#1d4ed8] sm:shadow-[0_12px_0_#1d4ed8] border-4 border-white text-white">
				<div class="text-3xl sm:text-5xl md:text-7xl mb-2 md:mb-4 drop-shadow-md animate-bounce-slow" style="animation-delay: 0.5s;">🔤</div>
				<h3 class="font-black text-xs sm:text-lg md:text-2xl tracking-wide">MENULIS HURUF A-Z</h3>
				<p class="text-[9px] sm:text-xs md:text-sm font-bold opacity-90 mt-1 md:mt-2 leading-tight">Belajar menulis alfabet besar A - Z</p>
			</div>

			<!-- Card 3: Menulis Hijaiyah -->
			<div onclick="window.location.href='{{ route('game.play.hijaiyah', $student->id) }}'" 
				 class="game-card bg-gradient-to-br from-purple-500 to-indigo-600 rounded-3xl p-3 sm:p-5 md:p-8 flex flex-col items-center text-center shadow-[0_6px_0_#4338ca] sm:shadow-[0_12px_0_#4338ca] border-4 border-white text-white">
				<div class="text-3xl sm:text-5xl md:text-7xl mb-2 md:mb-4 drop-shadow-md animate-bounce-slow" style="animation-delay: 1s;">🕌</div>
				<h3 class="font-black text-xs sm:text-lg md:text-2xl tracking-wide">MENULIS HIJAIYAH</h3>
				<p class="text-[9px] sm:text-xs md:text-sm font-bold opacity-90 mt-1 md:mt-2 leading-tight">Belajar menulis huruf Alif sampai Ya</p>
			</div>

			<!-- Card 4: Berhitung Ceria -->
			<div onclick="window.location.href='{{ route('game.play.tambah', $student->id) }}'" 
				 class="game-card bg-gradient-to-br from-emerald-400 to-green-600 rounded-3xl p-3 sm:p-5 md:p-8 flex flex-col items-center text-center shadow-[0_6px_0_#047857] sm:shadow-[0_12px_0_#047857] border-4 border-white text-white">
				<div class="text-3xl sm:text-5xl md:text-7xl mb-2 md:mb-4 drop-shadow-md animate-bounce-slow" style="animation-delay: 1.5s;">🍎</div>
				<h3 class="font-black text-xs sm:text-lg md:text-2xl tracking-wide">BERHITUNG CERIA</h3>
				<p class="text-[9px] sm:text-xs md:text-sm font-bold opacity-90 mt-1 md:mt-2 leading-tight">Tambah-tambahan hewan & buah</p>
			</div>

		</div>

	</div>

</body>
</html>
