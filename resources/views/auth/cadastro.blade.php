<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta — Studio Bella Olhar</title>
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
        /* 1. Esferas lavanda respirando no fundo */
        @keyframes blobDrift {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(35px, -25px) scale(1.08); }
            66% { transform: translate(-25px, 20px) scale(0.95); }
        }
        .animate-blob {
            animation: blobDrift 14s ease-in-out infinite;
        }
        .animation-delay-3000 {
            animation-delay: 3s;
        }
        .animation-delay-6000 {
            animation-delay: 6s;
        }

        /* 2. Elementos flutuando sozinhos pelo fundo */
        @keyframes floatRandom1 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); opacity: 0.45; }
            50% { transform: translate(18px, -28px) rotate(12deg); opacity: 0.9; }
        }
        @keyframes floatRandom2 {
            0%, 100% { transform: translate(0, 0) rotate(0deg); opacity: 0.35; }
            50% { transform: translate(-22px, -20px) rotate(-15deg); opacity: 0.85; }
        }
        @keyframes floatRandom3 {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.4; }
            50% { transform: translate(14px, 24px) scale(1.15); opacity: 0.8; }
        }
        .float-orb-1 { animation: floatRandom1 7s ease-in-out infinite; }
        .float-orb-2 { animation: floatRandom2 9s ease-in-out infinite; }
        .float-orb-3 { animation: floatRandom3 8s ease-in-out infinite; }

        /* 3. Anel pontilhado girando devagar */
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spinSlow 32s linear infinite;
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.38), transparent);
            transform: skewX(-20deg);
            animation: buttonShimmer 4.5s infinite;
        }

        /* 5. Faixa letreiro infinita no rodapé */
        @keyframes marqueeScroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marqueeScroll 30s linear infinite;
        }

        /* 6. Entrada suave do card */
        @keyframes cardEntrance {
            0% { opacity: 0; transform: translateY(24px) scale(0.98); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-card {
            animation: cardEntrance 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between bg-gradient-to-br from-lavender-50 via-white to-lavender-100/70 text-zinc-800 font-sans antialiased overflow-x-hidden relative selection:bg-lavender-200 selection:text-lavender-900">

    <!-- Elementos de Fundo Animados -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <!-- Esferas de luz lavanda -->
        <div class="absolute -top-24 -left-24 w-[28rem] h-[28rem] rounded-full bg-lavender-200/50 blur-3xl animate-blob"></div>
        <div class="absolute top-1/3 -right-28 w-[30rem] h-[30rem] rounded-full bg-lavender-300/35 blur-3xl animate-blob animation-delay-3000"></div>
        <div class="absolute -bottom-28 left-1/4 w-[26rem] h-[26rem] rounded-full bg-lavender-200/45 blur-3xl animate-blob animation-delay-6000"></div>

        <!-- Estrelas e formas delicadas flutuando sozinhas -->
        <span class="float-orb-1 absolute top-[16%] left-[13%] text-lavender-500/60 text-2xl select-none">✦</span>
        <span class="float-orb-2 absolute top-[24%] right-[15%] text-lavender-700/40 text-3xl select-none">✦</span>
        <span class="float-orb-3 absolute bottom-[20%] left-[18%] w-4 h-4 rounded-full border border-lavender-400/60"></span>
        <span class="float-orb-1 absolute bottom-[25%] right-[20%] w-3 h-3 rounded-full bg-lavender-400/40" style="animation-delay: 2s;"></span>
        <span class="float-orb-2 absolute top-[60%] left-[9%] text-lavender-400/70 text-lg select-none" style="animation-delay: 1.5s;">✧</span>
        <span class="float-orb-3 absolute top-[12%] right-[34%] text-lavender-500/50 text-base select-none" style="animation-delay: 3s;">✧</span>
    </div>

    <!-- Topo Minimalista -->
    <header class="relative z-10 w-full max-w-6xl mx-auto px-6 pt-7 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
            <span class="w-2.5 h-2.5 rounded-full bg-lavender-700 group-hover:scale-125 transition-transform"></span>
            <span class="font-serif text-2xl font-semibold tracking-tight text-zinc-900">
                Studio <span class="italic text-lavender-700">Bella Olhar</span>
            </span>
        </a>

        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-zinc-500 hover:text-lavender-700 transition-colors">
            <span>← Voltar ao site</span>
        </a>
    </header>

    <!-- Área Central do Formulário de Cadastro -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-6 py-10">
        <div class="relative w-full max-w-md animate-card">
            <!-- Anel decorativo girando suavemente atrás do card -->
            <div class="pointer-events-none absolute -inset-4 rounded-[2.6rem] border border-dashed border-lavender-300/70 animate-spin-slow hidden sm:block"></div>

            <!-- Card Principal -->
            <div class="relative bg-white/90 backdrop-blur-xl rounded-[2rem] p-8 sm:p-10 shadow-2xl shadow-lavender-900/10 border border-lavender-100">
                <div class="text-center mb-7">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-lavender-100/80 border border-lavender-200 text-lavender-900 text-[11px] font-semibold tracking-wider uppercase mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-lavender-700 animate-ping"></span>
                        Novo Cadastro
                    </div>

                    <h1 class="font-serif text-4xl font-semibold text-zinc-900">
                        Studio <span class="italic text-lavender-700 font-normal">Bella Olhar</span>
                    </h1>
                    <p class="text-sm text-zinc-500 mt-2 font-light">
                        Crie sua conta para gerenciar seus horários exclusivos
                    </p>
                </div>

                <!-- Mensagens de Erro -->
                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/cadastro') }}" class="space-y-4">
                    @csrf

                    <!-- Campo Nome Completo -->
                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">
                            Nome Completo
                        </label>
                        <input id="name"
                               type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               placeholder="Seu nome completo"
                               class="w-full px-4 py-3.5 rounded-2xl bg-lavender-50/50 border border-lavender-200 text-sm text-zinc-800 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
                    </div>

                    <!-- Campo E-mail -->
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">
                            E-mail
                        </label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="username"
                               placeholder="seu@email.com"
                               class="w-full px-4 py-3.5 rounded-2xl bg-lavender-50/50 border border-lavender-200 text-sm text-zinc-800 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
                    </div>

                    <!-- Campo Senha -->
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">
                            Senha
                        </label>
                        <div class="relative">
                            <input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Mínimo 8 caracteres"
                                   class="w-full px-4 py-3.5 rounded-2xl bg-lavender-50/50 border border-lavender-200 text-sm text-zinc-800 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all pr-12">
                            <button type="button"
                                    onclick="toggleField('password')"
                                    class="absolute inset-y-0 right-3.5 flex items-center text-xs font-medium text-zinc-400 hover:text-lavender-700 transition-colors">
                                Ver
                            </button>
                        </div>
                    </div>

                    <!-- Campo Confirmar Senha -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">
                            Confirmar Senha
                        </label>
                        <div class="relative">
                            <input id="password_confirmation"
                                   type="password"
                                   name="password_confirmation"
                                   required
                                   autocomplete="new-password"
                                   placeholder="Repita a senha"
                                   class="w-full px-4 py-3.5 rounded-2xl bg-lavender-50/50 border border-lavender-200 text-sm text-zinc-800 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all pr-12">
                            <button type="button"
                                    onclick="toggleField('password_confirmation')"
                                    class="absolute inset-y-0 right-3.5 flex items-center text-xs font-medium text-zinc-400 hover:text-lavender-700 transition-colors">
                                Ver
                            </button>
                        </div>
                    </div>

                    <!-- Botão Principal com Shimmer -->
                    <div class="pt-2">
                        <button type="submit"
                                class="btn-shimmer w-full py-4 rounded-full bg-lavender-700 text-white text-sm font-semibold tracking-wide hover:bg-lavender-900 transition-all shadow-lg shadow-lavender-500/25 cursor-pointer">
                            Criar Conta
                        </button>
                    </div>
                </form>

                <!-- Link para Login -->
                <p class="text-center text-xs text-zinc-500 mt-7 pt-6 border-t border-lavender-100">
                    Já possui uma conta?
                    <a href="{{ route('login') }}" class="font-semibold text-lavender-700 hover:text-lavender-900 underline decoration-lavender-300 underline-offset-4 transition-colors">
                        Fazer login
                    </a>
                </p>
            </div>
        </div>
    </main>

    <!-- Faixa Letreiro Contínua no Rodapé -->
    <footer class="relative z-10 border-t border-lavender-100 bg-white/70 backdrop-blur-sm py-3.5 overflow-hidden select-none">
        <div class="animate-marquee flex items-center gap-10 text-xs tracking-[0.22em] uppercase text-lavender-900/70 font-medium">
            <span>Studio Bella Olhar</span>
            <span class="text-lavender-500">✦</span>
            <span>Design Estratégico</span>
            <span class="text-lavender-500">✦</span>
            <span>Brow Lamination</span>
            <span class="text-lavender-500">✦</span>
            <span>Lash Lifting</span>
            <span class="text-lavender-500">✦</span>
            <span>Volume Brasileiro</span>
            <span class="text-lavender-500">✦</span>
            <span>Agendamento Exclusivo</span>
            <span class="text-lavender-500">✦</span>
            <!-- Cópia para loop contínuo -->
            <span>Studio Bella Olhar</span>
            <span class="text-lavender-500">✦</span>
            <span>Design Estratégico</span>
            <span class="text-lavender-500">✦</span>
            <span>Brow Lamination</span>
            <span class="text-lavender-500">✦</span>
            <span>Lash Lifting</span>
            <span class="text-lavender-500">✦</span>
            <span>Volume Brasileiro</span>
            <span class="text-lavender-500">✦</span>
            <span>Agendamento Exclusivo</span>
            <span class="text-lavender-500">✦</span>
        </div>
    </footer>

    <script>
        function toggleField(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>