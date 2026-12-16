<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petualangan Otot Raka & Naya — Buku Edukasi AR</title>
    <meta name="description" content="Buku cerita interaktif AR: scan halaman buku Raka & Naya, kenali otot tubuh dalam 3D, lalu jawab kuis bersama Pita Otot.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #F5E3CC;
            --paper: #FFFDF8;
            --ink: #3A2418;
            --ink-soft: #8C6A4A;
            --red: #D9473F;
            --red-dark: #9E2B25;
            --gold: #F5B82E;
            --gold-dark: #C98A12;
            --green: #6DBE4B;
            --green-dark: #4A8F2F;
            --lip: #E3CBAE;
        }
        body {
            font-family: 'Nunito', sans-serif;
            color: var(--ink);
            background-color: var(--cream);
            background-image:
                radial-gradient(ellipse 520px 380px at 8% 12%, rgba(239, 201, 166, .75), transparent 70%),
                radial-gradient(ellipse 600px 420px at 92% 38%, rgba(239, 201, 166, .6), transparent 70%),
                radial-gradient(ellipse 520px 380px at 20% 78%, rgba(255, 253, 248, .55), transparent 70%),
                radial-gradient(ellipse 560px 400px at 85% 92%, rgba(239, 201, 166, .55), transparent 70%);
            background-attachment: fixed;
        }
        h1, h2, h3, .font-fun { font-family: 'Fredoka', sans-serif; }

        /* ---------- Tombol tebal ala buku anak (sama seperti di aplikasi) ---------- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .55rem;
            font-family: 'Fredoka', sans-serif; font-weight: 600;
            border-radius: 9999px; padding: .85rem 1.7rem;
            box-shadow: 0 6px 0 var(--btn-lip);
            transition: transform .12s ease, box-shadow .12s ease, filter .12s ease;
            user-select: none;
        }
        .btn:hover { filter: brightness(1.04); transform: translateY(-1px); box-shadow: 0 7px 0 var(--btn-lip); }
        .btn:active { transform: translateY(5px); box-shadow: 0 1px 0 var(--btn-lip); }
        .btn-red   { background: var(--red);   color: #fff; --btn-lip: var(--red-dark); text-shadow: 0 2px 0 rgba(120, 30, 25, .35); }
        .btn-gold  { background: var(--gold);  color: var(--ink); --btn-lip: var(--gold-dark); }
        .btn-white { background: var(--paper); color: var(--red-dark); --btn-lip: var(--lip); }

        /* ---------- Kartu & awan ---------- */
        .card {
            background: var(--paper);
            border-radius: 28px;
            box-shadow: 0 8px 0 var(--lip), 0 22px 40px -18px rgba(120, 70, 30, .35);
        }
        .cloud { position: relative; }
        .cloud::before {
            content: ''; position: absolute; left: 7%; right: 7%; top: -38px; height: 60px; pointer-events: none;
            background:
                radial-gradient(circle at 10% 100%, var(--paper) 28px, transparent 29px),
                radial-gradient(circle at 30% 100%, var(--paper) 44px, transparent 45px),
                radial-gradient(circle at 52% 100%, var(--paper) 54px, transparent 55px),
                radial-gradient(circle at 74% 100%, var(--paper) 42px, transparent 43px),
                radial-gradient(circle at 92% 100%, var(--paper) 28px, transparent 29px);
        }
        /* Isi kartu awan selalu di atas tonjolan awan, supaya tulisan tidak tertutup */
        .cloud > * { position: relative; z-index: 1; }
        /* Versi kecil untuk balon kata */
        .cloud-sm::before {
            left: 10%; right: 10%; top: -20px; height: 34px;
            background:
                radial-gradient(circle at 15% 100%, var(--paper) 14px, transparent 15px),
                radial-gradient(circle at 38% 100%, var(--paper) 22px, transparent 23px),
                radial-gradient(circle at 62% 100%, var(--paper) 26px, transparent 27px),
                radial-gradient(circle at 85% 100%, var(--paper) 16px, transparent 17px);
        }
        .chip {
            display: inline-flex; align-items: center; gap: .4rem;
            border-radius: 9999px; padding: .35rem 1rem;
            font-weight: 900; font-size: .78rem; letter-spacing: .04em;
            box-shadow: 0 4px 0 var(--chip-lip);
        }
        .chip-red   { background: var(--red);   color: #fff;        --chip-lip: var(--red-dark); }
        .chip-gold  { background: var(--gold);  color: var(--ink);  --chip-lip: var(--gold-dark); }
        .chip-green { background: var(--green); color: #fff;        --chip-lip: var(--green-dark); }

        /* Tepi tirai bergelombang di bawah navbar */
        .valance {
            height: 22px;
            background: radial-gradient(circle at 50% 0, var(--red) 15px, transparent 16px) 0 0 / 34px 22px repeat-x;
            filter: drop-shadow(0 4px 0 rgba(158, 43, 37, .35));
        }
        .valance-up {
            height: 22px;
            background: radial-gradient(circle at 50% 100%, var(--red) 15px, transparent 16px) 0 0 / 34px 22px repeat-x;
        }

        /* Animasi lembut */
        @keyframes bob { 0%, 100% { transform: translateY(0) rotate(-1deg); } 50% { transform: translateY(-12px) rotate(1.5deg); } }
        @keyframes floaty { 0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); } 50% { transform: translateY(-8px) rotate(var(--r, 0deg)); } }
        .bob { animation: bob 3.4s ease-in-out infinite; }
        .floaty { animation: floaty 4s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .bob, .floaty { animation: none; } }

        .gallery { scroll-snap-type: x mandatory; scrollbar-width: thin; scrollbar-color: var(--lip) transparent; }
        .gallery > * { scroll-snap-align: center; }
    </style>
</head>
@php
    $ebookPath = 'ebook/Petualangan-Otot-Raka-dan-Naya.pdf';
    $ebookName = 'Petualangan Otot Raka dan Naya.pdf';
    $ebookFile = public_path($ebookPath);
    $ebookSize = is_file($ebookFile) ? number_format(filesize($ebookFile) / 1048576, 1, ',', '.') . ' MB' : null;
@endphp
<body class="min-h-screen flex flex-col">

    {{-- ======================= NAVBAR ======================= --}}
    <header class="sticky top-0 z-40">
        <div class="bg-[#FFFDF8]/90 backdrop-blur">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">
                <a href="#" class="flex items-center gap-3">
                    <span class="w-12 h-12 rounded-2xl bg-[#D9473F] shadow-[0_4px_0_#9E2B25] flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/pita-otot-wave.png') }}" alt="" class="w-12 h-12 object-cover scale-125 translate-y-1" onerror="this.replaceWith('💪')">
                    </span>
                    <span class="leading-none">
                        <span class="font-fun text-xl sm:text-2xl text-[#D9473F] block">Anatomi Otot</span>
                        <span class="hidden sm:block text-xs font-extrabold text-[#8C6A4A]">Petualangan Raka & Naya</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-1 font-extrabold text-[#5C4633]">
                    <a href="#buku" class="px-4 py-2 rounded-full hover:bg-[#F5E3CC] transition">Cerita Buku</a>
                    <a href="#materi" class="px-4 py-2 rounded-full hover:bg-[#F5E3CC] transition">Materi</a>
                    <a href="#ebook" class="px-4 py-2 rounded-full hover:bg-[#F5E3CC] transition">E-book</a>
                    <a href="#cara-bermain" class="px-4 py-2 rounded-full hover:bg-[#F5E3CC] transition">Cara Bermain</a>
                    <a href="#leaderboard" class="px-4 py-2 rounded-full hover:bg-[#F5E3CC] transition">Papan Juara</a>
                </nav>

                <a href="#leaderboard" class="btn btn-gold !py-2.5 !px-5 text-sm sm:text-base whitespace-nowrap">🏆 <span class="hidden sm:inline">Papan</span> Skor</a>
            </div>
        </div>
        <div class="valance"></div>
    </header>

    <main class="flex-1">

        {{-- ======================= HERO ======================= --}}
        <section class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-10 sm:pt-14 pb-16">
            {{-- Stiker melayang --}}
            <div aria-hidden="true" class="pointer-events-none select-none">
                <span class="floaty absolute left-2 top-6 text-3xl" style="--r:-18deg">🦴</span>
                <span class="floaty absolute right-6 top-2 text-2xl" style="animation-delay:.8s">✨</span>
                <span class="floaty absolute left-[46%] bottom-6 text-2xl" style="animation-delay:1.4s">❤️</span>
            </div>

            <div class="grid lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                <div class="lg:col-span-6 space-y-6 relative z-10">
                    <span class="chip chip-gold">📖 BUKU INTERAKTIF AR • KELOMPOK 41</span>

                    <h1 class="font-fun text-4xl sm:text-5xl lg:text-[3.6rem] leading-[1.08] text-[#3A2418]">
                        Ayo jelajahi cara kerja
                        <span class="relative inline-block text-[#D9473F]">
                            otot tubuh
                            <svg class="absolute left-0 -bottom-2 w-full h-3" viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 8 C 40 2, 70 12, 105 6 S 170 2, 197 7" fill="none" stroke="#F5B82E" stroke-width="5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        bersama Raka & Naya!
                    </h1>

                    <p class="text-[#5C4633] text-base sm:text-lg font-bold leading-relaxed max-w-xl">
                        Kenali <strong class="text-[#3A2418]">otot kaki</strong> yang membuat kita bisa melangkah, berlari, dan melompat,
                        serta <strong class="text-[#3A2418]">otot tangan</strong> yang membantu kita meraih, melempar, dan menangkap.
                        Scan gambar <em>SCAN ME!</em> di buku, putar otot 3D-nya, lalu jawab kuis bersama <strong class="text-[#D9473F]">Pita Otot</strong>!
                    </p>

                    <div class="flex flex-wrap gap-4 pt-1">
                        <a href="#cara-bermain" class="btn btn-red text-lg">🎮 Cara Bermain</a>
                        <a href="#leaderboard" class="btn btn-white text-lg">⭐ Lihat Skor</a>
                        <a href="{{ asset($ebookPath) }}" download="{{ $ebookName }}" class="btn btn-gold text-lg">📖 Unduh E-book</a>
                    </div>

                    {{-- Statistik dari database --}}
                    <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-3 max-w-xl">
                        @foreach ([
                            ['👦', $stats['total_players'], 'Penjelajah', '#D9473F'],
                            ['📷', $stats['total_sessions'], 'Sesi Bermain', '#4A8F2F'],
                            ['⭐', number_format($stats['highest_score']), 'Skor Tertinggi', '#C98A12'],
                        ] as [$icon, $value, $label, $color])
                            <div class="card !rounded-3xl px-3 py-4 text-center">
                                <div class="w-10 h-10 mx-auto rounded-full bg-[#F5E3CC] flex items-center justify-center text-xl mb-1">{{ $icon }}</div>
                                <div class="font-fun text-2xl sm:text-3xl" style="color: {{ $color }}">{{ $value }}</div>
                                <div class="text-[11px] sm:text-xs font-extrabold text-[#8C6A4A]">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Ilustrasi: halaman buku + Pita Otot --}}
                <div class="lg:col-span-6 relative max-w-lg w-full mx-auto pb-28 sm:pb-24">
                    <div class="absolute inset-6 rounded-full bg-[#FFFDF8]/70 blur-3xl" aria-hidden="true"></div>

                    <div class="relative card p-3 rotate-[2deg]">
                        <img src="{{ asset('images/story-3.png') }}" alt="Naya bermain lempar-tangkap bola"
                             class="w-full h-auto rounded-[20px]" onerror="this.closest('.card').style.display='none'">
                        <span class="chip chip-red absolute -top-3 right-6">HALAMAN 3</span>
                    </div>

                    {{-- Pita Otot berdiri di pojok kiri bawah, balon kata di luar gambar --}}
                    <div class="absolute bottom-0 left-0 right-0 flex items-end gap-1 sm:gap-2">
                        <img src="{{ asset('images/pita-otot-wave.png') }}" alt="Pita Otot melambai"
                             class="bob shrink-0 w-32 h-32 sm:w-48 sm:h-48 object-cover -ml-3 sm:-ml-10 drop-shadow-[0_10px_8px_rgba(120,70,30,.25)]"
                             onerror="this.style.display='none'">
                        <div class="card cloud cloud-sm px-5 pt-4 pb-3 mb-1 max-w-[16rem] -rotate-1">
                            <p class="font-fun text-base sm:text-lg leading-snug">
                                Halo! Aku <span class="text-[#D9473F]">Pita Otot</span>. Yuk kenalan sama otot kaki &amp; otot tanganmu!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ======================= CERITA BUKU ======================= --}}
        <section id="buku" class="scroll-mt-28 max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <div class="text-center mb-8">
                <span class="chip chip-red">📚 ISI BUKU</span>
                <h2 class="font-fun text-3xl sm:text-5xl mt-4">Intip halaman buku <span class="text-[#D9473F]">Raka & Naya</span></h2>
                <p class="font-bold text-[#8C6A4A] mt-2">Ikuti Raka dan Naya bermain di halaman rumah sambil mengenal otot kaki dan otot tangan.</p>
            </div>

            <div class="gallery flex items-stretch gap-6 overflow-x-auto pb-8 pt-3 px-2">
                @php
                    $pages = [
                        1 => ['Pemanasan dulu!', 'Raka dan Naya meregangkan badan dan menyapa Pita Otot.', '🤸'],
                        2 => ['Hup, melompat!', 'Otot kaki membantu Raka melangkah, berlari, dan melompat.', '🦵'],
                        3 => ['Tangkap bolanya!', 'Otot tangan membantu Naya melempar dan menangkap bola.', '💪'],
                        4 => ['Kerja sama', 'Otot kaki dan otot tangan bekerja sama, permainan makin seru.', '🤝'],
                        5 => ['Waktunya istirahat', 'Saat otot lelah: istirahat, minum air, dan makan buah.', '🍎'],
                    ];
                @endphp
                @foreach ($pages as $page => [$pageTitle, $pageText, $pageIcon])
                    <figure class="card p-3 shrink-0 flex flex-col w-[78%] sm:w-[46%] lg:w-[31%] {{ $page % 2 ? 'rotate-[-1deg]' : 'rotate-[1deg]' }}">
                        <img src="{{ asset('images/story-' . $page . '.png') }}" alt="Halaman buku {{ $page }}" loading="lazy"
                             class="w-full aspect-[4/3] object-cover rounded-[18px] bg-[#F5E3CC]"
                             onerror="this.closest('figure').style.display='none'">
                        <figcaption class="px-2 pt-3 pb-1 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-fun text-lg">{{ $pageIcon }} {{ $pageTitle }}</span>
                                <span class="text-xs font-extrabold text-[#8C6A4A] whitespace-nowrap">Hal. {{ $page }}</span>
                            </div>
                            <p class="text-sm font-bold text-[#5C4633] mt-1">{{ $pageText }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            {{-- Unduh e-book --}}
            <div id="ebook" class="scroll-mt-28 card mt-2 px-5 sm:px-8 py-6 flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">
                <div class="w-16 h-16 shrink-0 rounded-2xl bg-[#FCE3DE] flex items-center justify-center text-4xl shadow-[inset_0_-5px_0_#F3B9AE]">📖</div>
                <div class="flex-1">
                    <h3 class="font-fun text-2xl">Baca bukunya di rumah, yuk!</h3>
                    <p class="text-sm font-bold text-[#5C4633] mt-1">
                        Unduh e-book <strong>Petualangan Otot Raka &amp; Naya</strong> (PDF, 5 halaman{{ $ebookSize ? ', ' . $ebookSize : '' }}).
                        Gambar <em>SCAN ME!</em> di dalamnya bisa langsung di-scan dengan aplikasi Anatomi Otot.
                    </p>
                </div>
                <div class="flex flex-wrap justify-center gap-3 shrink-0">
                    <a href="{{ asset($ebookPath) }}" target="_blank" rel="noopener" class="btn btn-white">👀 Lihat</a>
                    <a href="{{ asset($ebookPath) }}" download="{{ $ebookName }}" class="btn btn-red">⬇️ Unduh PDF</a>
                </div>
            </div>
        </section>

        {{-- ======================= MATERI OTOT ======================= --}}
        <section id="materi" class="scroll-mt-28 max-w-6xl mx-auto px-4 sm:px-6 py-12">
            <div class="text-center mb-14">
                <span class="chip chip-gold">💡 MATERI BUKU</span>
                <h2 class="font-fun text-3xl sm:text-5xl mt-4">Kenalan dengan <span class="text-[#D9473F]">ototmu</span></h2>
                <p class="font-bold text-[#8C6A4A] mt-2">Ringkasan materi yang dijelaskan Pita Otot di dalam buku</p>
            </div>

            @php
                $materi = [
                    ['🦵', 'Otot Kaki', 'Membantu kita <strong>melangkah, berlari, dan melompat</strong> dengan kuat, seperti Raka saat melompati batu loncatan.', ['Paha', 'Betis', 'Bokong']],
                    ['💪', 'Otot Tangan', 'Membantu kita <strong>melambai, meraih, melempar, dan memegang</strong> benda dengan gesit, seperti Naya saat menangkap bola.', ['Bahu', 'Lengan atas', 'Lengan bawah']],
                    ['🍎', 'Saat Otot Lelah', 'Setelah lama bermain, otot butuh <strong>istirahat</strong>. Minum air dan makan buah supaya siap bermain lagi besok!', ['Istirahat', 'Minum air', 'Makan buah']],
                ];
            @endphp

            <div class="grid sm:grid-cols-3 gap-10 sm:gap-6">
                @foreach ($materi as [$icon, $title, $text, $tags])
                    <div class="card cloud px-6 pt-8 pb-7">
                        <div class="w-16 h-16 rounded-2xl bg-[#F5E3CC] flex items-center justify-center text-4xl mb-4 shadow-[inset_0_-5px_0_#E3CBAE]">{{ $icon }}</div>
                        <h3 class="font-fun text-2xl mb-2">{{ $title }}</h3>
                        <p class="text-sm font-bold text-[#5C4633] leading-relaxed mb-4">{!! $text !!}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                                <span class="text-xs font-extrabold text-[#9E2B25] bg-[#FCE3DE] rounded-full px-3 py-1">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card mt-10 px-6 py-5 flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                <img src="{{ asset('images/pita-otot-celebrate.png') }}" alt="" class="w-24 h-24 shrink-0 object-cover scale-125 bob" onerror="this.style.display='none'">
                <p class="font-fun text-lg sm:text-xl">
                    Otot kaki dan otot tangan <span class="text-[#D9473F]">bekerja sama</span> supaya kita bisa bermain dengan seru. Jaga ototmu, ya!
                </p>
            </div>
        </section>

        {{-- ======================= CARA BERMAIN ======================= --}}
        <section id="cara-bermain" class="scroll-mt-28 max-w-6xl mx-auto px-4 sm:px-6 py-12">
            <div class="text-center mb-14">
                <span class="chip chip-green">🎮 PANDUAN BERMAIN</span>
                <h2 class="font-fun text-3xl sm:text-5xl mt-4">Cara bermain <span class="text-[#D9473F]">Anatomi Otot</span></h2>
                <p class="font-bold text-[#8C6A4A] mt-2">Cukup 3 langkah mudah untuk memulai petualanganmu</p>
            </div>

            @php
                $steps = [
                    ['1', 'Masukkan namamu', 'Buka aplikasi Anatomi Otot di Android, lalu tulis nama penjelajahmu di halaman utama.', '✏️', 'chip-red'],
                    ['2', 'Scan buku & ketuk otot', 'Tekan <strong>Ayo scan buku!</strong> dan arahkan kamera ke gambar <em>SCAN ME!</em> di buku. Ketuk bagian otot yang berwarna untuk mengenal namanya.', '📷', 'chip-gold'],
                    ['3', 'Jawab kuis & cek skor', 'Tekan <strong>Ayo jawab kuis!</strong> dan jawab pertanyaan dari Pita Otot. Skormu langsung tersimpan di papan juara!', '🏆', 'chip-green'],
                ];
            @endphp

            <div class="grid sm:grid-cols-3 gap-10 sm:gap-6 relative">
                <div aria-hidden="true" class="hidden sm:block absolute top-[4.2rem] left-[17%] right-[17%] border-t-[4px] border-dashed border-[#E3CBAE]"></div>
                @foreach ($steps as [$no, $title, $text, $icon, $chip])
                    <div class="card cloud relative pt-10 px-6 pb-7 text-center">
                        <span class="chip {{ $chip }} absolute -top-4 left-1/2 -translate-x-1/2 !text-base !px-4 font-fun">Langkah {{ $no }}</span>
                        <div class="w-20 h-20 mx-auto rounded-full bg-[#F5E3CC] flex items-center justify-center text-4xl mb-4 shadow-[inset_0_-5px_0_#E3CBAE]">{{ $icon }}</div>
                        <h3 class="font-fun text-2xl mb-2">{{ $title }}</h3>
                        <p class="text-sm font-bold text-[#5C4633] leading-relaxed">{!! $text !!}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ======================= PAPAN JUARA ======================= --}}
        <section id="leaderboard" class="scroll-mt-28 max-w-5xl mx-auto px-4 sm:px-6 py-14">
            <div class="card cloud px-5 sm:px-10 pt-10 pb-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <span class="chip chip-gold">🔄 TERSINKRON DENGAN APLIKASI</span>
                        <h2 class="font-fun text-3xl sm:text-4xl mt-3">Papan <span class="text-[#D9473F]">Juara</span></h2>
                        <p class="text-sm font-bold text-[#8C6A4A]">Total skor semua penjelajah dari aplikasi Anatomi Otot</p>
                    </div>
                    <button onclick="window.location.reload()" class="btn btn-white !py-2.5 !px-5 text-sm self-start sm:self-auto">🔄 Segarkan</button>
                </div>

                @if ($leaderboard->isEmpty())
                    <div class="rounded-3xl bg-[#FBF1E4] p-8 flex flex-col sm:flex-row items-center gap-6 text-center sm:text-left">
                        <img src="{{ asset('images/pita-otot-think.png') }}" alt="" class="w-40 h-40 object-cover scale-110 bob" onerror="this.style.display='none'">
                        <div>
                            <p class="font-fun text-2xl mb-1">Belum ada skor yang masuk!</p>
                            <p class="font-bold text-[#8C6A4A]">Mainkan aplikasi Anatomi Otot di ponselmu, scan bukunya, lalu selesaikan kuis untuk tampil di sini.</p>
                        </div>
                    </div>
                @else
                    @php
                        $top = $leaderboard->take(3)->values();
                        $rest = $leaderboard->slice(3)->values();
                        $podiumOrder = array_values(array_filter([1, 0, 2], fn ($i) => $i < $top->count()));
                        $medal = [
                            0 => ['🥇', 'bg-[#F5B82E]', 'shadow-[0_6px_0_#C98A12]', 'h-36 sm:h-44'],
                            1 => ['🥈', 'bg-[#DCD6CF]', 'shadow-[0_6px_0_#B3AAA0]', 'h-24 sm:h-32'],
                            2 => ['🥉', 'bg-[#E3A877]', 'shadow-[0_6px_0_#B97A48]', 'h-20 sm:h-24'],
                        ];
                    @endphp

                    {{-- Podium 3 besar --}}
                    <div class="flex items-end justify-center gap-3 sm:gap-6 mb-10">
                        @foreach ($podiumOrder as $i)
                            @php $p = $top[$i]; [$emoji, $bg, $lip, $height] = $medal[$i]; @endphp
                            <div class="flex flex-col items-center w-[31%] max-w-[12rem]">
                                <div class="relative mb-3">
                                    @if ($i === 0)
                                        <span class="absolute -top-7 left-1/2 -translate-x-1/2 text-3xl">👑</span>
                                    @endif
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#FFFDF8] shadow-[0_5px_0_#E3CBAE] flex items-center justify-center font-fun text-2xl sm:text-3xl text-[#D9473F] ring-4 ring-[#F5E3CC]">
                                        {{ mb_strtoupper(mb_substr($p->player_name, 0, 1)) }}
                                    </div>
                                </div>
                                <div class="font-fun text-base sm:text-lg text-center leading-tight truncate max-w-full">{{ $p->player_name }}</div>
                                <div class="text-xs font-extrabold text-[#8C6A4A] mb-3">{{ number_format($p->total_score) }} poin</div>
                                <div class="w-full {{ $height }} {{ $bg }} {{ $lip }} rounded-t-3xl rounded-b-xl flex items-start justify-center pt-3 text-3xl sm:text-4xl">{{ $emoji }}</div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Peringkat berikutnya --}}
                    @if ($rest->isNotEmpty())
                        <div class="space-y-3">
                            @foreach ($rest as $index => $player)
                                <div class="flex items-center justify-between gap-3 sm:gap-4 rounded-2xl bg-[#FBF1E4] px-3 sm:px-4 py-3">
                                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                        <div class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 rounded-full bg-[#FFFDF8] shadow-[0_4px_0_#E3CBAE] font-fun text-lg flex items-center justify-center text-[#8C6A4A]">
                                            {{ $index + 4 }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-fun text-lg truncate">{{ $player->player_name }}</div>
                                            <div class="text-[11px] sm:text-xs font-extrabold text-[#8C6A4A] truncate">
                                                {{ $player->sessions_played }} sesi • terbaik {{ $player->best_stars }}⭐<span class="hidden sm:inline"> • {{ $player->total_muscles }} otot</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="chip chip-green !text-xs sm:!text-sm !px-3 sm:!px-4 shrink-0 whitespace-nowrap">{{ number_format($player->total_score) }} poin</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif

                {{-- Riwayat skor terbaru --}}
                @if ($recentHistories->isNotEmpty())
                    <div class="mt-10 pt-8 border-t-[3px] border-dashed border-[#E3CBAE]">
                        <h3 class="font-fun text-2xl mb-4">🕒 Riwayat skor terbaru</h3>
                        {{-- Header kolom (hanya di layar lebar) --}}
                        <div class="hidden sm:grid grid-cols-[1fr_6rem_7rem_9rem] gap-4 px-4 pb-1 text-[#8C6A4A] text-xs font-extrabold uppercase tracking-wider">
                            <span>Pemain</span><span>Skor</span><span>Bintang</span><span class="text-right">Waktu</span>
                        </div>
                        <div class="space-y-2">
                            @foreach ($recentHistories as $row)
                                <div class="rounded-2xl bg-[#FBF1E4] px-4 py-3 font-bold text-sm
                                            flex items-center justify-between gap-3
                                            sm:grid sm:grid-cols-[1fr_6rem_7rem_9rem] sm:gap-4">
                                    <div class="min-w-0">
                                        <div class="truncate">{{ $row->player_name }}</div>
                                        <div class="sm:hidden text-[11px] font-extrabold text-[#8C6A4A]">{{ $row->created_at->locale('id')->diffForHumans() }}</div>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0 sm:contents">
                                        <span class="text-[#D9473F] w-12 text-right sm:w-auto sm:text-left">+{{ $row->score }}</span>
                                        <span class="whitespace-nowrap text-xs sm:text-sm w-14 sm:w-auto">{{ str_repeat('⭐', max(1, $row->stars)) }}</span>
                                    </div>
                                    <span class="hidden sm:block text-right text-[#8C6A4A] text-xs whitespace-nowrap">{{ $row->created_at->locale('id')->diffForHumans() }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>

    {{-- ======================= FOOTER ======================= --}}
    <footer class="mt-10">
        <div class="valance-up"></div>
        <div class="bg-[#D9473F] text-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/pita-otot-celebrate.png') }}" alt="" class="w-20 h-20 shrink-0 object-cover scale-125" onerror="this.style.display='none'">
                    <div>
                        <p class="font-fun text-xl">Anatomi Otot Raka & Naya</p>
                        <p class="text-sm font-bold text-[#FFE3DC]">Buku Edukasi AR • Kelompok 41</p>
                    </div>
                </div>
                <p class="text-sm font-bold text-[#FFE3DC]">© 2026 Kelompok 41 • kelompok41.pwi2.my.id</p>
            </div>
        </div>
    </footer>

</body>
</html>
