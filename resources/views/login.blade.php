<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TulisAsik - Login PAUD</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="bg-sky-300 w-full relative select-none font-sans flex items-center justify-center">

    <!-- --- Latar Belakang Pemandangan --- -->
    
    <!-- Matahari: Posisi absolute di pojok -->
    <div class="absolute top-2 right-2 md:top-8 md:right-8 animate-bounce-slow z-0 pointer-events-none">
        <svg class="w-12 h-12 md:w-20 md:h-20 drop-shadow-lg" viewBox="0 0 24 24" fill="#FACC15" stroke="#FACC15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="4"></circle>
            <path d="M12 2v2"></path><path d="M12 20v2"></path>
            <path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path>
            <path d="M2 12h2"></path><path d="M20 12h2"></path>
            <path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path>
        </svg>
    </div>

    <!-- Awan-awan -->
    <div class="absolute top-8 left-4 md:top-16 md:left-10 text-white/80 animate-pulse z-0 pointer-events-none">
        <svg class="w-10 h-10 md:w-16 md:h-16" viewBox="0 0 24 24" fill="currentColor" stroke="none">
            <path d="M17.5 19c0-1.7-1.3-3-3-3h-1.1c-.1-1.3-.8-2.5-1.9-3.4C10.5 11.7 9 12 7.5 13c-1.5 1-2.5 2.7-2.5 4.5v.5c0 1.7 1.3 3 3 3h9.5c1.7 0 3-1.3 3-3z"/>
        </svg>
    </div>
    
    <!-- Rumput -->
    <div class="absolute bottom-0 w-full h-16 md:h-28 bg-green-400 rounded-t-[30px] md:rounded-t-[50px] border-t-4 md:border-t-8 border-green-500 shadow-inner z-0 pointer-events-none"></div>

    <!-- Dekorasi Bulat -->
    <div class="absolute bottom-12 left-2 md:bottom-20 md:left-10 w-8 h-8 md:w-16 md:h-16 bg-red-400 rounded-full opacity-80 blur-sm z-0 pointer-events-none"></div>
    <div class="absolute bottom-6 right-6 md:bottom-10 md:right-20 w-6 h-6 md:w-12 md:h-12 bg-yellow-400 rounded-full opacity-80 blur-sm z-0 pointer-events-none"></div>

    <!-- --- Konten Utama (Center) --- -->
    <div class="relative z-10 w-full max-w-md mx-4 sm:mx-6 flex flex-col items-center justify-center py-4 sm:py-6">
        
        <!-- Judul: Lebih compact -->
        <div class="mb-3 md:mb-4 text-center transform hover:scale-105 transition-transform duration-300 shrink-0">
            <div class="inline-flex items-center justify-center bg-white p-2 md:p-3 rounded-full shadow-lg border-2 md:border-4 border-yellow-400 mb-1">
                <svg class="w-6 h-6 md:w-10 md:h-10 text-orange-500 mr-2 transform -rotate-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                    <path d="m15 5 4 4"></path>
                </svg>
                <h1 class="text-2xl md:text-5xl font-extrabold text-blue-600 tracking-wider">
                    Tulis<span class="text-pink-500">Asik</span>
                </h1>
            </div>
            <p class="text-white font-bold text-xs md:text-lg drop-shadow-md tracking-wide hidden xs:block">Belajar Sambil Bermain!</p>
        </div>

        <!-- Kartu Login: Compact Mode -->
        <div class="w-full bg-white rounded-xl md:rounded-3xl shadow-xl border-b-4 md:border-b-8 border-r-4 md:border-r-8 border-blue-200 overflow-hidden flex flex-col shrink-0">
            
            <!-- Tab Header: Slimmer -->
            <div class="flex bg-gray-100 p-1 gap-1">
                <button id="tab-ortu" class="flex-1 flex items-center justify-center min-h-11 py-2 rounded-lg md:rounded-2xl font-bold text-sm md:text-lg transition-all duration-300 bg-yellow-400 text-yellow-900 shadow-sm">
                    <svg class="w-4 h-4 md:w-5 md:h-5 mr-1 fill-yellow-700 text-yellow-700" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    Orang Tua
                </button>
                <button id="tab-guru" class="flex-1 flex items-center justify-center min-h-11 py-2 rounded-lg md:rounded-2xl font-bold text-sm md:text-lg transition-all duration-300 bg-transparent text-gray-400 hover:bg-gray-200">
                    <svg class="w-4 h-4 md:w-5 md:h-5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                    Guru
                </button>
            </div>

            <!-- Area Form: Compact Padding -->
            <div class="p-4 sm:p-5 md:p-6 flex-1 flex flex-col justify-center">
                
                @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm animate-fadeIn relative" role="alert">
                    <div class="flex items-center">
                        <div class="py-1">
                            <svg class="fill-current h-6 w-6 text-red-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold">Waduh, Gagal Masuk!</p>
                            <p class="text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm animate-fadeIn" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            @endif

                <!-- Form Siswa/Ortu -->
                <form id="form-ortu" action="{{ route('ortu.login') }}" method="POST" class="space-y-3 md:space-y-4 animate-fadeIn w-full">
                    @csrf 
                    <div class="text-center">
                        <p class="text-gray-600 font-medium text-xs md:text-base">Ayah/Bunda, siapa nama ananda?</p>
                    </div>

                    <div class="space-y-1">
                        <div class="relative group">
                            <input type="text" name="childName" id="childName" class="block w-full min-h-11 px-3 py-2.5 md:py-3 text-center border-4 border-yellow-300 rounded-xl md:rounded-3xl leading-5 bg-white placeholder-gray-300 focus:outline-none focus:border-orange-400 focus:ring-2 focus:ring-orange-100 transition-all font-black text-lg md:text-2xl text-gray-700 uppercase tracking-widest" placeholder="NAMA ANAK" autocomplete="off" required>
                        </div>
                    </div>

                    <button type="submit" class="w-full group relative flex justify-center items-center min-h-11 py-2 md:py-3 px-4 border-b-4 md:border-b-8 border-green-600 rounded-xl md:rounded-2xl shadow-md text-base md:text-xl font-black text-white bg-green-500 hover:bg-green-400 hover:border-green-500 active:border-b-0 active:translate-y-1 focus:outline-none transition-all">
                        MASUK
                    </button>
                </form>

                <!-- Form Guru -->
                <form id="form-guru" action="{{ route('guru.login') }}" method="POST" class="space-y-3 md:space-y-4 animate-fadeIn hidden-form w-full">
                @csrf 
                <div class="space-y-1 md:space-y-2">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 md:h-5 md:w-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </div>
                        <input type="text" name="username" id="username" class="block w-full min-h-11 pl-10 md:pl-11 pr-3 py-2.5 md:py-3 border-2 border-gray-200 rounded-lg md:rounded-2xl bg-blue-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 transition-all font-medium text-sm md:text-lg" placeholder="Username / NIP" required>
                    </div>
                </div>

                <div class="space-y-1 md:space-y-2">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 md:h-5 md:w-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                        <input type="password" name="password" id="password" class="block w-full min-h-11 pl-10 md:pl-11 pr-3 py-2.5 md:py-3 border-2 border-gray-200 rounded-lg md:rounded-2xl bg-blue-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 transition-all font-medium text-sm md:text-lg" placeholder="Kata Sandi" required>
                    </div>
                </div>

                <button type="submit" class="w-full flex justify-center items-center min-h-11 py-2 md:py-3 px-4 border border-transparent rounded-lg md:rounded-2xl shadow-md text-based md:text-xl font-black text-white bg-blue-500 hover:bg-blue-600 active:scale-95 transition-all">
                    MASUK
                </button>
            </form>

            </div>
            
            <!-- Footer: Hidden on super small screens -->
            <div class="bg-gray-50 px-3 py-2 text-center border-t border-gray-100 shrink-0">
               <p class="text-[10px] md:text-sm text-gray-400">© 2024 PAUD Ceria Indonesia</p>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>