<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Bella Olhar — Design de Sobrancelhas & Cílios</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        lavender: {
                            50: '#FAF8FF',
                            100: '#F3EEFF',
                            200: '#E5DBFF',
                            300: '#D0BFFF',
                            500: '#8B5CF6',
                            700: '#6D28D9',
                            900: '#2E1065',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* 1. Flutuação contínua e suave (Hero e selos) */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(8px) rotate(1.5deg); }
        }
        .animate-float {
            animation: floatSlow 6s ease-in-out infinite;
        }
        .animate-float-badge {
            animation: floatReverse 5s ease-in-out infinite;
        }

        /* 2. Esferas de luz lavanda respirando no fundo */
        @keyframes blobDrift {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(25px, -20px) scale(1.06); }
            66% { transform: translate(-20px, 15px) scale(0.96); }
        }
        .animate-blob {
            animation: blobDrift 14s ease-in-out infinite;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }

        /* 3. Faixa letreiro infinita (Marquee) */
        @keyframes marqueeScroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marqueeScroll 28s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        /* 4. Brilho automático (Shimmer) no botão principal */
        @keyframes buttonShimmer {
            0% { left: -100%; }
            25% { left: 120%; }
            100% { left: 120%; }
        }
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-20deg);
            animation: buttonShimmer 5s infinite;
        }

        /* 5. Rotação lenta de estrela/selo decorativo */
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spinSlow 24s linear infinite;
        }

        /* 6. Revelação suave ao rolar a página */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Efeito de brilho sutil no card */
        .procedure-card {
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease, border-color 0.45s ease;
        }
        .procedure-card:hover {
            transform: translateY(-6px);
        }
    </style>
</head>
<body class="bg-white text-zinc-800 font-sans antialiased overflow-x-hidden selection:bg-lavender-200 selection:text-lavender-900">

    <!-- Navbar Minimalista Fixa -->
    <header class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur-md border-b border-lavender-100 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="#" class="flex items-center gap-2.5 group">
                <span class="w-2.5 h-2.5 rounded-full bg-lavender-700 group-hover:scale-125 transition-transform"></span>
                <span class="font-serif text-2xl font-semibold tracking-tight text-zinc-900">
                    Studio <span class="italic text-lavender-700">Bella Olhar</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-zinc-600">
                <a href="#protocolos" class="hover:text-lavender-700 transition-colors">Protocolos</a>
                <a href="#experiencia" class="hover:text-lavender-700 transition-colors">A Experiência</a>
                <a href="#contato" class="hover:text-lavender-700 transition-colors">Contato</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/agenda') }}" class="px-5 py-2.5 rounded-full bg-lavender-700 text-white text-sm font-medium hover:bg-lavender-900 transition-all shadow-sm">
                        Painel Administrativo
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-zinc-600 hover:text-lavender-700 px-3 py-2 transition-colors">
                        Área Restrita
                    </a>
                    <a href="#protocolos" class="btn-shimmer px-5 py-2.5 rounded-full bg-lavender-700 text-white text-sm font-medium hover:bg-lavender-900 transition-all shadow-sm">
                        Ver Protocolos
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section com Movimentos Contínuos -->
    <section class="relative pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-gradient-to-b from-lavender-50/80 via-white to-white">
        <!-- Esferas de luz lavanda se movendo sozinhas no fundo -->
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-lavender-200/45 blur-3xl animate-blob"></div>
        <div class="pointer-events-none absolute top-40 -right-24 w-[28rem] h-[28rem] rounded-full bg-lavender-100/80 blur-3xl animate-blob animation-delay-4000"></div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Texto Editorial -->
                <div class="lg:col-span-6 space-y-7 reveal active">
                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-lavender-100/80 border border-lavender-200 text-lavender-900 text-xs font-medium tracking-wider uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-lavender-700 animate-ping"></span>
                        Estética Facial & Arquitetura do Olhar
                    </div>

                    <h1 class="font-serif text-5xl md:text-6xl lg:text-[4.15rem] font-semibold text-zinc-900 leading-[1.06] tracking-tight">
                        A simetria natural que revela a <span class="italic text-lavender-700 font-normal">sua melhor expressão.</span>
                    </h1>

                    <p class="text-base md:text-lg text-zinc-600 leading-relaxed max-w-xl font-light">
                        Protocolos personalizados de design de sobrancelhas e extensão de cílios com visagismo estratégico, produtos hipoalergênicos e acabamento leve.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="#protocolos" class="btn-shimmer px-8 py-4 rounded-full bg-lavender-700 text-white text-sm font-medium tracking-wide hover:bg-lavender-900 transition-all shadow-lg shadow-lavender-500/20">
                            Explorar Protocolos
                        </a>
                        <a href="#experiencia" class="px-7 py-4 rounded-full bg-white border border-lavender-200 text-zinc-800 text-sm font-medium hover:border-lavender-500 hover:text-lavender-700 transition-all">
                            Conhecer o Studio
                        </a>
                    </div>

                    <div class="pt-6 border-t border-lavender-100 grid grid-cols-3 gap-6 max-w-md">
                        <div>
                            <p class="font-serif text-3xl font-semibold text-zinc-900">+1.200</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Olhares transformados</p>
                        </div>
                        <div>
                            <p class="font-serif text-3xl font-semibold text-zinc-900">100%</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Visagismo sob medida</p>
                        </div>
                        <div>
                            <p class="font-serif text-3xl font-semibold text-zinc-900">5.0 ★</p>
                            <p class="text-xs text-zinc-500 mt-0.5">Avaliação das clientes</p>
                        </div>
                    </div>
                </div>

                <!-- Imagem Principal Flutuando Suavemente -->
                <div class="lg:col-span-6 relative flex justify-center">
                    <!-- Anel decorativo girando bem devagar atrás da foto -->
                    <div class="pointer-events-none absolute -inset-4 rounded-[2.5rem] border border-dashed border-lavender-300/70 animate-spin-slow hidden sm:block"></div>

                    <div class="relative w-full max-w-md animate-float">
                        <div class="aspect-[4/5] rounded-[2rem] overflow-hidden shadow-2xl shadow-lavender-900/10 border-4 border-white bg-lavender-50">
                            <img src="{{ asset('images/hero_image.jpg') }}"
                                 alt="Studio Bella Olhar - Resultado Editorial"
                                 class="w-full h-full object-cover">
                        </div>

                        <!-- Selo Flutuante 1 -->
                        <div class="animate-float-badge absolute -left-5 bottom-10 bg-white/95 backdrop-blur-md px-5 py-3.5 rounded-2xl shadow-xl border border-lavender-100">
                            <p class="text-[11px] uppercase tracking-widest text-lavender-700 font-semibold">Atendimento Exclusivo</p>
                            <p class="font-serif text-lg text-zinc-900 font-semibold mt-0.5">Hora Marcada & Sem Espera</p>
                        </div>

                        <!-- Selo Flutuante 2 -->
                        <div class="animate-float-badge absolute -right-4 top-8 bg-lavender-900 text-white px-4 py-3 rounded-2xl shadow-lg" style="animation-delay: 1.5s;">
                            <p class="font-serif italic text-base">Beleza & Precisão</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Faixa Letreiro Contínua (Se mexendo sozinha infinitamente) -->
    <div class="border-y border-lavender-100 bg-lavender-50/70 py-4 overflow-hidden select-none">
        <div class="animate-marquee flex items-center gap-10 text-sm tracking-[0.2em] uppercase text-lavender-900/80 font-medium">
            <span>Design Estratégico</span>
            <span class="text-lavender-500">✦</span>
            <span>Brow Lamination</span>
            <span class="text-lavender-500">✦</span>
            <span>Lash Lifting</span>
            <span class="text-lavender-500">✦</span>
            <span>Extensão Fio a Fio</span>
            <span class="text-lavender-500">✦</span>
            <span>Volume Brasileiro</span>
            <span class="text-lavender-500">✦</span>
            <span>Design com Henna</span>
            <span class="text-lavender-500">✦</span>
            <span>Combos VIP</span>
            <span class="text-lavender-500">✦</span>
            <!-- Cópia exata para o loop infinito perfeito -->
            <span>Design Estratégico</span>
            <span class="text-lavender-500">✦</span>
            <span>Brow Lamination</span>
            <span class="text-lavender-500">✦</span>
            <span>Lash Lifting</span>
            <span class="text-lavender-500">✦</span>
            <span>Extensão Fio a Fio</span>
            <span class="text-lavender-500">✦</span>
            <span>Volume Brasileiro</span>
            <span class="text-lavender-500">✦</span>
            <span>Design com Henna</span>
            <span class="text-lavender-500">✦</span>
            <span>Combos VIP</span>
            <span class="text-lavender-500">✦</span>
        </div>
    </div>

    <!-- Catálogo de Procedimentos -->
    <section id="protocolos" class="py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-14 reveal">
                <span class="text-xs font-semibold tracking-[0.22em] uppercase text-lavender-700">Menu de Procedimentos</span>
                <h2 class="font-serif text-4xl md:text-5xl font-semibold text-zinc-900 mt-2">
                    Nossos <span class="italic text-lavender-700 font-normal">Protocolos</span>
                </h2>
                <p class="text-zinc-500 text-sm md:text-base mt-3 font-light">
                    Selecione uma categoria para visualizar os tratamentos disponíveis e valores.
                </p>

                <!-- Botões de Filtro Interativos -->
                <div class="flex flex-wrap justify-center gap-2.5 mt-8" id="filter-buttons">
                    <button type="button" data-filter="todos" class="filter-btn active px-5 py-2 rounded-full text-xs font-semibold tracking-wider uppercase bg-lavender-700 text-white transition-all shadow-sm">
                        Todos (8)
                    </button>
                    <button type="button" data-filter="sobrancelhas" class="filter-btn px-5 py-2 rounded-full text-xs font-semibold tracking-wider uppercase bg-lavender-50 text-zinc-600 hover:bg-lavender-100 transition-all">
                        Sobrancelhas
                    </button>
                    <button type="button" data-filter="cilios" class="filter-btn px-5 py-2 rounded-full text-xs font-semibold tracking-wider uppercase bg-lavender-50 text-zinc-600 hover:bg-lavender-100 transition-all">
                        Cílios
                    </button>
                    <button type="button" data-filter="combos" class="filter-btn px-5 py-2 rounded-full text-xs font-semibold tracking-wider uppercase bg-lavender-50 text-zinc-600 hover:bg-lavender-100 transition-all">
                        Combos VIP
                    </button>
                </div>
            </div>

            <!-- Grid dos 8 Procedimentos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7" id="procedures-grid">

                <!-- 1. Design Personalizado -->
                <article class="procedure-card reveal group bg-white rounded-3xl border border-lavender-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-300" data-category="sobrancelhas">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/sobrancelha_design.jpg') }}" alt="Design Personalizado" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-semibold uppercase tracking-wider text-lavender-900">
                            Sobrancelhas
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Design Personalizado</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Mapeamento geométrico facial e alinhamento preciso dos fios respeitando a estrutura natural.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-50 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 block">Investimento</span>
                                <span class="font-serif text-xl font-bold text-lavender-700">R$ 55,00</span>
                            </div>
                            <span class="text-xs text-zinc-400">40 min</span>
                        </div>
                    </div>
                </article>

                <!-- 2. Design com Henna -->
                <article class="procedure-card reveal group bg-white rounded-3xl border border-lavender-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-300" data-category="sobrancelhas">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/sobrancelha_henna.jpg') }}" alt="Design com Henna" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-semibold uppercase tracking-wider text-lavender-900">
                            Sobrancelhas
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Design com Henna</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Preenchimento sombreado de alta fixação para corrigir falhas com efeito degradê natural.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-50 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 block">Investimento</span>
                                <span class="font-serif text-xl font-bold text-lavender-700">R$ 75,00</span>
                            </div>
                            <span class="text-xs text-zinc-400">50 min</span>
                        </div>
                    </div>
                </article>

                <!-- 3. Brow Lamination -->
                <article class="procedure-card reveal group bg-white rounded-3xl border border-lavender-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-300" data-category="sobrancelhas">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/sobrancelha_lamination.jpg') }}" alt="Brow Lamination" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-semibold uppercase tracking-wider text-lavender-900">
                            Sobrancelhas
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Brow Lamination</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Alinhamento e nutrição profunda dos fios para sobrancelhas encorpadas, penteadas e modernas.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-50 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 block">Investimento</span>
                                <span class="font-serif text-xl font-bold text-lavender-700">R$ 140,00</span>
                            </div>
                            <span class="text-xs text-zinc-400">1h 10m</span>
                        </div>
                    </div>
                </article>

                <!-- 4. Lash Lifting -->
                <article class="procedure-card reveal group bg-white rounded-3xl border border-lavender-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-300" data-category="cilios">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/cilios_lifting.jpg') }}" alt="Lash Lifting" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-semibold uppercase tracking-wider text-lavender-900">
                            Cílios
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Lash Lifting</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Curvatura, coloração e hidratação dos seus cílios naturais da raiz às pontas sem extensões.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-50 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 block">Investimento</span>
                                <span class="font-serif text-xl font-bold text-lavender-700">R$ 130,00</span>
                            </div>
                            <span class="text-xs text-zinc-400">1h 15m</span>
                        </div>
                    </div>
                </article>

                <!-- 5. Extensão Fio a Fio -->
                <article class="procedure-card reveal group bg-white rounded-3xl border border-lavender-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-300" data-category="cilios">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/cilios_fio_a_fio.jpg') }}" alt="Extensão Fio a Fio" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-semibold uppercase tracking-wider text-lavender-900">
                            Cílios
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Extensão Fio a Fio</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Aplicação clássica de um fio de seda ultrafino sobre cada fio natural para efeito rímel elegante.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-50 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 block">Investimento</span>
                                <span class="font-serif text-xl font-bold text-lavender-700">R$ 160,00</span>
                            </div>
                            <span class="text-xs text-zinc-400">1h 50m</span>
                        </div>
                    </div>
                </article>

                <!-- 6. Volume Brasileiro -->
                <article class="procedure-card reveal group bg-white rounded-3xl border border-lavender-100 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-300" data-category="cilios">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/cilios_volume.jpg') }}" alt="Volume Brasileiro" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-semibold uppercase tracking-wider text-lavender-900">
                            Cílios
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Volume Brasileiro</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Fios tecnológicos em formato Y que proporcionam densidade marcante, leveza e alta retenção.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-50 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 block">Investimento</span>
                                <span class="font-serif text-xl font-bold text-lavender-700">R$ 190,00</span>
                            </div>
                            <span class="text-xs text-zinc-400">2h 00m</span>
                        </div>
                    </div>
                </article>

                <!-- 7. Combo Olhar Completo -->
                <article class="procedure-card reveal group bg-gradient-to-b from-lavender-50/60 to-white rounded-3xl border border-lavender-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-500" data-category="combos">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/combo_volume_henna.jpg') }}" alt="Combo Olhar Completo" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-lavender-700 text-white text-[10px] font-semibold uppercase tracking-wider">
                            Combo VIP
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Combo Olhar Completo</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Volume Brasileiro + Design com Henna na mesma sessão para harmonização completa do olhar.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 line-through">R$ 265,00</span>
                                <span class="font-serif text-xl font-bold text-lavender-700 block">R$ 235,00</span>
                            </div>
                            <span class="text-xs text-lavender-700 font-medium">2h 30m</span>
                        </div>
                    </div>
                </article>

                <!-- 8. Combo Brow + Lash -->
                <article class="procedure-card reveal group bg-gradient-to-b from-lavender-50/60 to-white rounded-3xl border border-lavender-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-lavender-500" data-category="combos">
                    <div class="relative aspect-[4/3] overflow-hidden bg-lavender-50">
                        <img src="{{ asset('images/combo_lamination_lifting.jpg') }}" alt="Combo Brow + Lash" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-lavender-700 text-white text-[10px] font-semibold uppercase tracking-wider">
                            Combo VIP
                        </span>
                    </div>
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <h3 class="font-serif text-2xl font-semibold text-zinc-900">Combo Brow + Lash</h3>
                            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                                Brow Lamination + Lash Lifting combinados para realçar a beleza natural sem manutenção diária.
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-lavender-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-zinc-400 line-through">R$ 270,00</span>
                                <span class="font-serif text-xl font-bold text-lavender-700 block">R$ 240,00</span>
                            </div>
                            <span class="text-xs text-lavender-700 font-medium">1h 50m</span>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- Seção A Experiência -->
    <section id="experiencia" class="py-20 bg-lavender-50/60 border-y border-lavender-100">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="reveal bg-white p-8 rounded-3xl border border-lavender-100 shadow-sm">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-lavender-100 text-lavender-700 items-center justify-center font-serif text-xl font-bold">01</span>
                    <h3 class="font-serif text-2xl font-semibold text-zinc-900 mt-5">Visagismo Exclusivo</h3>
                    <p class="text-sm text-zinc-500 mt-2 leading-relaxed">
                        Cada rosto possui proporções únicas. Analisamos sua estrutura óssea e estilo pessoal antes de iniciar qualquer procedimento.
                    </p>
                </div>

                <div class="reveal bg-white p-8 rounded-3xl border border-lavender-100 shadow-sm" style="transition-delay: 120ms;">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-lavender-100 text-lavender-700 items-center justify-center font-serif text-xl font-bold">02</span>
                    <h3 class="font-serif text-2xl font-semibold text-zinc-900 mt-5">Biossegurança & Conforto</h3>
                    <p class="text-sm text-zinc-500 mt-2 leading-relaxed">
                        Materiais 100% descartáveis, esterilização rigorosa e ambiente climatizado pensado para seu descanso durante a sessão.
                    </p>
                </div>

                <div class="reveal bg-white p-8 rounded-3xl border border-lavender-100 shadow-sm" style="transition-delay: 240ms;">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-lavender-100 text-lavender-700 items-center justify-center font-serif text-xl font-bold">03</span>
                    <h3 class="font-serif text-2xl font-semibold text-zinc-900 mt-5">Alta Retenção & Leveza</h3>
                    <p class="text-sm text-zinc-500 mt-2 leading-relaxed">
                        Adesivos de última geração e fios tecnológicos que preservam a saúde dos seus fios naturais por semanas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rodapé Editorial -->
    <footer id="contato" class="bg-white py-14">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <span class="font-serif text-2xl font-semibold text-zinc-900">
                    Studio <span class="italic text-lavender-700">Bella Olhar</span>
                </span>
                <p class="text-xs text-zinc-500 mt-1">Atendimento de Terça a Sábado • 09h às 19h</p>
            </div>

            <div class="text-xs text-zinc-400">
                &copy; {{ date('Y') }} Studio Bella Olhar. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <!-- Scripts de Filtro e Animação ao Rolar -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Animação de revelação ao rolar a página
            const revealElements = document.querySelectorAll('.reveal');
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('active');
                        }, index * 60);
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            revealElements.forEach(el => revealObserver.observe(el));

            // 2. Filtro interativo das categorias
            const filterButtons = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.procedure-card');

            filterButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterButtons.forEach(b => {
                        b.classList.remove('bg-lavender-700', 'text-white', 'shadow-sm');
                        b.classList.add('bg-lavender-50', 'text-zinc-600');
                    });
                    btn.classList.remove('bg-lavender-50', 'text-zinc-600');
                    btn.classList.add('bg-lavender-700', 'text-white', 'shadow-sm');

                    const filter = btn.getAttribute('data-filter');

                    cards.forEach(card => {
                        const category = card.getAttribute('data-category');
                        if (filter === 'todos' || category === filter) {
                            card.style.display = 'flex';
                            requestAnimationFrame(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            });
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(12px)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 250);
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
