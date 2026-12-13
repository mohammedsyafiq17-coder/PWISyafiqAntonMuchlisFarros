<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petualangan Otot Raka & Naya — Buku Edukasi AR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #F7E5D0;
            color: #2B2118;
            background-image:
                radial-gradient(circle at 15% 20%, rgba(255, 255, 255, 0.55) 0%, transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(255, 255, 255, 0.45) 0%, transparent 28%),
                radial-gradient(#E3C6A8 1.5px, transparent 1.5px);
            background-size: 100% 100%, 100% 100%, 26px 26px;
        }
        h1, h2, h3, .font-storybook {
            font-family: 'Fredoka', sans-serif;
        }
        /* Gaya Awan Putih Lembut seperti di Halaman Buku Canva */
        .story-cloud {
            background: rgba(255, 252, 248, 0.94);
            border: 3px solid #E8C9A8;
            box-shadow: 0 10px 25px rgba(139, 90, 43, 0.12), inset 0 -4px 0 #F2DEC8;
        }
        .storybook-card {
            background: #FFFDF9;
            border: 3px solid #3B2B1E;
            box-shadow: 0 6px 0 #3B2B1E;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .storybook-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 0 #3B2B1E;
        }
        .storybook-btn {
            border: 3px solid #3B2B1E;
            box-shadow: 0 4px 0 #3B2B1E;
            transition: all 0.12s ease;
        }
        .storybook-btn:active {
            transform: translateY(3px);
            box-shadow: 0 1px 0 #3B2B1E;
        }
        /* Dekorasi Tirai Atas seperti di Buku Cerita */
        .curtain-banner {
            background: linear-gradient(180deg, #D96B58 0%, #C85644 100%);
            border-bottom: 4px solid #3B2B1E;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- NAVBAR BERTEMA TIRAI PANGGUNG BUKU -->
    <header class="sticky top-0 z-40 curtain-banner text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
            <a href="#" class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-full bg-[#FFF3D6] text-[#D96B58] border-[3px] border-[#3B2B1E] flex items-center justify-center font-storybook text-xl shadow-[0_3px_0_#3B2B1E]">
                    🦴
                </span>
                <div>
                    <span class="font-storybook text-xl sm:text-2xl tracking-wide block leading-none">
                        ANATOMI OTOT
                    </span>
                    <span class="text-xs font-bold text-[#FFE8CC]">Petualangan Raka & Naya</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 font-extrabold text-sm lg:text-base text-[#FFF8F0]">
                <a href="#tentang" class="hover:text-[#FFD166] transition">Cerita Buku</a>
                <a href="#how-to-play" class="hover:text-[#FFD166] transition">How to Play</a>
                <a href="#leaderboard" class="hover:text-[#FFD166] transition">Leaderboard Skor</a>
            </nav>

            <a href="#leaderboard" class="storybook-btn bg-[#FFD166] text-[#3B2B1E] font-storybook px-5 py-2 rounded-full text-sm sm:text-base">
                🏆 Papan Skor
            </a>
        </div>
    </header>

    <!-- HERO SECTION DENGAN NUANSA AWAN & ILUSTRASI RAKA-NAYA -->
    <section id="tentang" class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 pb-12">
        <div class="story-cloud rounded-[40px] p-6 sm:p-10 relative overflow-hidden">
            <!-- Ornamen Melayang khas halaman buku -->
            <div class="flex items-center justify-between text-2xl sm:text-3xl mb-4 opacity-85 select-none">
                <span>🦴 ✨ 🍂</span>
                <span>❤️ ✨ 🦴</span>
            </div>

            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6 space-y-5">
                    <span class="inline-block bg-[#FCE3C5] text-[#8C4A19] font-extrabold text-xs sm:text-sm px-4 py-1.5 rounded-full border-2 border-[#3B2B1E]">
                        📖 Buku Interaktif Augmented Reality • Kelompok 41
                    </span>
                    <h1 class="font-storybook text-4xl sm:text-5xl lg:text-6xl text-[#3B2B1E] leading-tight">
                        Ayo Jelajahi Cara Kerja <span class="text-[#D96B58]">Otot Tubuh</span> Bersama Raka & Naya!
                    </h1>
                    <p class="text-[#5C4633] text-base sm:text-lg font-bold leading-relaxed">
                        Arahkan kamera aplikasi <strong>Anatomi Otot</strong> di Android ke halaman buku cerita untuk melihat animasi 3D otot berkontraksi dan berelaksasi secara langsung!
                    </p>

                    <div class="flex flex-wrap gap-4 pt-1">
                        <a href="#how-to-play" class="storybook-btn bg-[#D96B58] text-white font-storybook px-7 py-3.5 rounded-full text-lg">
                            🎮 Cara Bermain
                        </a>
                        <a href="#leaderboard" class="storybook-btn bg-[#68B984] text-white font-storybook px-7 py-3.5 rounded-full text-lg">
                            ⭐ Lihat Semua Skor
                        </a>
                    </div>

                    <!-- Statistik Database Live -->
                    <div class="grid grid-cols-3 gap-3 pt-3">
                        <div class="bg-[#FFF7EC] rounded-2xl p-3 border-2 border-[#3B2B1E] text-center">
                            <div class="font-storybook text-2xl sm:text-3xl text-[#D96B58]">{{ $stats['total_players'] }}</div>
                            <div class="text-xs font-extrabold text-[#6E5641]">Penjelajah</div>
                        </div>
                        <div class="bg-[#EEF7F0] rounded-2xl p-3 border-2 border-[#3B2B1E] text-center">
                            <div class="font-storybook text-2xl sm:text-3xl text-[#3D9960]">{{ $stats['total_sessions'] }}</div>
                            <div class="text-xs font-extrabold text-[#6E5641]">Sesi Scan AR</div>
                        </div>
                        <div class="bg-[#FFF4D2] rounded-2xl p-3 border-2 border-[#3B2B1E] text-center">
                            <div class="font-storybook text-2xl sm:text-3xl text-[#D9821E]">{{ $stats['highest_score'] }}</div>
                            <div class="text-xs font-extrabold text-[#6E5641]">Skor Tertinggi</div>
                        </div>
                    </div>
                </div>

                <!-- Preview Halaman Buku Raka & Naya -->
                <div class="lg:col-span-6">
                    <div class="storybook-card rounded-[32px] overflow-hidden bg-[#F4DEC7] p-2">
                        <img src="{{ asset('images/story-5.png') }}"
                             onerror="this.style.display='none'"
                             alt="Ilustrasi Buku Raka dan Naya"
                             class="w-full h-auto rounded-[24px] object-cover">
                        <div class="p-4 text-center">
                            <p class="font-storybook text-lg text-[#3B2B1E]">
                                "Minum air putih, makan buah segar, dan peregangan ringan membuat otot kembali rileks!"
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW TO PLAY APLIKASI -->
    <section id="how-to-play" class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <div class="text-center mb-10">
            <span class="inline-block bg-[#68B984] text-white font-storybook px-5 py-1.5 rounded-full border-2 border-[#3B2B1E] text-sm mb-3">
                PANDUAN BERMAIN APLIKASI AR
            </span>
            <h2 class="font-storybook text-3xl sm:text-5xl text-[#3B2B1E]">
                How to Play <span class="text-[#D96B58]">Anatomi Otot</span>
            </h2>
            <p class="font-bold text-[#6E5641] mt-2">Ikuti 4 langkah mudah untuk memulai petualangan scan bukumu</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="storybook-card rounded-3xl p-6 flex flex-col justify-between bg-[#FFFDF9]">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#D96B58] text-white font-storybook text-2xl flex items-center justify-center border-[3px] border-[#3B2B1E] mb-4">1</div>
                    <h3 class="font-storybook text-2xl mb-2 text-[#3B2B1E]">Masukkan Namamu</h3>
                    <p class="text-sm font-bold text-[#5C4633]">Buka aplikasi Unity Anatomi Otot di Android dan ketik nama petualangmu pada kolom nama di halaman utama.</p>
                </div>
                <div class="mt-5 text-3xl">✏️</div>
            </div>

            <div class="storybook-card rounded-3xl p-6 flex flex-col justify-between bg-[#FFFDF9]">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#FFD166] text-[#3B2B1E] font-storybook text-2xl flex items-center justify-center border-[3px] border-[#3B2B1E] mb-4">2</div>
                    <h3 class="font-storybook text-2xl mb-2 text-[#3B2B1E]">Pilih Bab Buku</h3>
                    <p class="text-sm font-bold text-[#5C4633]">Pilih <strong>Daftar Cerita</strong> atau langsung tekan <strong>Mulai Scan AR</strong> sesuai halaman buku Raka & Naya.</p>
                </div>
                <div class="mt-5 text-3xl">📖</div>
            </div>

            <div class="storybook-card rounded-3xl p-6 flex flex-col justify-between bg-[#FFFDF9]">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#68B984] text-white font-storybook text-2xl flex items-center justify-center border-[3px] border-[#3B2B1E] mb-4">3</div>
                    <h3 class="font-storybook text-2xl mb-2 text-[#3B2B1E]">Scan Ilustrasi Buku</h3>
                    <p class="text-sm font-bold text-[#5C4633]">Arahkan kamera ke gambar otot pada buku hingga model 3D otot muncul dan bergerak di layar.</p>
                </div>
                <div class="mt-5 text-3xl">📷</div>
            </div>

            <div class="storybook-card rounded-3xl p-6 flex flex-col justify-between bg-[#FFFDF9]">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-[#5B8FB9] text-white font-storybook text-2xl flex items-center justify-center border-[3px] border-[#3B2B1E] mb-4">4</div>
                    <h3 class="font-storybook text-2xl mb-2 text-[#3B2B1E]">Simpan & Cek Skor</h3>
                    <p class="text-sm font-bold text-[#5C4633]">Tekan <strong>Selesai & Lihat Skor</strong>. Skormu otomatis tersimpan ke API dan muncul di papan peringkat bawah!</p>
                </div>
                <div class="mt-5 text-3xl">🏆</div>
            </div>
        </div>
    </section>

    <!-- LEADERBOARD SEMUA SCORE USER -->
    <section id="leaderboard" class="max-w-5xl mx-auto px-4 sm:px-6 py-12 w-full flex-1">
        <div class="storybook-card rounded-[36px] p-6 sm:p-10 bg-[#FFFDF9]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b-[3px] border-[#3B2B1E] pb-6 mb-6">
                <div>
                    <span class="inline-block bg-[#FFF4D2] text-[#3B2B1E] font-extrabold text-xs px-3.5 py-1 rounded-full border-2 border-[#3B2B1E] mb-2">
                        🏆 TERSINKRONISASI DENGAN API UNITY
                    </span>
                    <h2 class="font-storybook text-3xl sm:text-4xl text-[#3B2B1E]">
                        Leaderboard <span class="text-[#D96B58]">Semua Skor Pemain</span>
                    </h2>
                </div>
                <button onclick="window.location.reload()" class="storybook-btn bg-[#FFD166] text-[#3B2B1E] font-storybook px-5 py-2.5 rounded-full text-sm self-start sm:self-auto">
                    🔄 Segarkan Peringkat
                </button>
            </div>

            @if($leaderboard->isEmpty())
                <div class="bg-[#FFF7EC] border-2 border-dashed border-[#3B2B1E] rounded-2xl p-8 text-center">
                    <p class="font-storybook text-xl text-[#3B2B1E] mb-1">Belum ada skor yang masuk dari aplikasi!</p>
                    <p class="text-sm font-bold text-[#6E5641]">Mainkan aplikasi AR Anatomi Otot di ponselmu, lalu selesaikan sesi scan untuk tampil di sini.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($leaderboard as $index => $player)
                        @php
                            $rank = $index + 1;
                            $badgeStyle = match($rank) {
                                1 => 'bg-[#FFD166] text-[#3B2B1E]',
                                2 => 'bg-[#E2E8F0] text-[#3B2B1E]',
                                3 => 'bg-[#E09F67] text-white',
                                default => 'bg-[#F7E5D0] text-[#3B2B1E]',
                            };
                        @endphp
                        <div class="flex items-center justify-between p-4 rounded-2xl border-[2.5px] border-[#3B2B1E] {{ $rank === 1 ? 'bg-[#FFF7EC]' : 'bg-white' }}">
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-full {{ $badgeStyle }} border-2 border-[#3B2B1E] font-storybook text-lg flex items-center justify-center shrink-0">
                                    #{{ $rank }}
                                </div>
                                <div>
                                    <div class="font-storybook text-lg sm:text-xl text-[#3B2B1E] flex items-center gap-2">
                                        {{ $player->player_name }}
                                        @if($rank === 1) <span>👑</span> @endif
                                    </div>
                                    <div class="text-xs font-extrabold text-[#6E5641]">
                                        {{ $player->total_muscles }} Otot Dipelajari • {{ $player->sessions_played }} Sesi Scan • Terbaik: {{ $player->best_stars }}⭐
                                    </div>
                                </div>
                            </div>

                            <div class="bg-[#68B984] text-white font-storybook px-4 py-1.5 rounded-full border-2 border-[#3B2B1E] text-base sm:text-lg shrink-0">
                                {{ number_format($player->total_score) }} Poin
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Riwayat Skor Per Sesi -->
            @if($recentHistories->isNotEmpty())
                <div class="mt-10 pt-6 border-t-2 border-dashed border-[#D8BFA5]">
                    <h3 class="font-storybook text-xl text-[#3B2B1E] mb-4">🕒 Riwayat Skor Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b-2 border-[#3B2B1E] text-[#6E5641]">
                                    <th class="py-2 pr-4">Pemain</th>
                                    <th class="py-2 px-4">Bab</th>
                                    <th class="py-2 px-4">Skor</th>
                                    <th class="py-2 px-4">Bintang</th>
                                    <th class="py-2 pl-4">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0DEC9] font-bold">
                                @foreach($recentHistories as $row)
                                    <tr>
                                        <td class="py-2.5 pr-4">{{ $row->player_name }}</td>
                                        <td class="py-2.5 px-4">Bab {{ $row->chapter_id }}</td>
                                        <td class="py-2.5 px-4 text-[#D96B58]">+{{ $row->score }}</td>
                                        <td class="py-2.5 px-4">{{ str_repeat('⭐', max(1, $row->stars)) }}</td>
                                        <td class="py-2.5 pl-4 text-[#6E5641] text-xs">{{ $row->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t-[3px] border-[#3B2B1E] bg-[#FFFDF9] py-6 text-center text-sm font-extrabold text-[#6E5641]">
        <p>© 2026 Kelompok 41 — Buku Edukasi AR <span class="text-[#D96B58]">Anatomi Otot Raka & Naya</span> • kelompok41.pwi2.my.id</p>
    </footer>

</body>
</html>