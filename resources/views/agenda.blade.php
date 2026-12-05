<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos — Studio Bella Olhar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        /* 1. Esferas lavanda respirando suavemente no fundo */
        @keyframes blobDrift {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -20px) scale(1.06); }
            66% { transform: translate(-20px, 18px) scale(0.96); }
        }
        .animate-blob {
            animation: blobDrift 16s ease-in-out infinite;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }

        /* 2. Estrelas flutuando discretamente no fundo */
        @keyframes floatSubtle {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.35; }
            50% { transform: translateY(-16px) rotate(10deg); opacity: 0.75; }
        }
        .animate-star {
            animation: floatSubtle 8s ease-in-out infinite;
        }

        /* 3. Brilho automático (Shimmer) no botão principal */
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

        /* 4. Faixa letreiro infinita no rodapé */
        @keyframes marqueeScroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marqueeScroll 32s linear infinite;
        }

        /* 5. Entrada suave dos blocos */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between bg-gradient-to-br from-lavender-50/90 via-white to-lavender-100/50 text-zinc-800 font-sans antialiased overflow-x-hidden relative selection:bg-lavender-200 selection:text-lavender-900">

    <!-- Elementos de Fundo Animados (Discretos para não atrapalhar a leitura) -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-28 -left-28 w-[30rem] h-[30rem] rounded-full bg-lavender-200/40 blur-3xl animate-blob"></div>
        <div class="absolute top-1/2 -right-32 w-[32rem] h-[32rem] rounded-full bg-lavender-200/35 blur-3xl animate-blob animation-delay-4000"></div>
        <span class="animate-star absolute top-[18%] right-[8%] text-lavender-500/40 text-2xl select-none">✦</span>
        <span class="animate-star absolute bottom-[22%] left-[6%] text-lavender-700/30 text-xl select-none" style="animation-delay: 2.5s;">✧</span>
    </div>

    <!-- Alerta Toast Editorial -->
    @if(session('sucesso'))
        <div id="toast" class="fixed bottom-6 right-6 z-50 bg-lavender-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl shadow-lavender-900/25 border border-lavender-500/30 flex items-center gap-3 text-sm font-medium animate-fade-up">
            <span class="w-2 h-2 rounded-full bg-lavender-300 animate-ping"></span>
            <span>{{ session('sucesso') }}</span>
            <button onclick="document.getElementById('toast').remove()" class="text-lavender-300 hover:text-white ml-2 transition-colors">✕</button>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 4500);</script>
    @endif

    <!-- Cabeçalho Minimalista Fixo -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-lavender-100">
        <div class="max-w-6xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3.5">
                <a href="/" class="flex items-center gap-2.5 group">
                    <span class="w-2.5 h-2.5 rounded-full bg-lavender-700 group-hover:scale-125 transition-transform"></span>
                    <span class="font-serif text-2xl font-semibold tracking-tight text-zinc-900">
                        Studio <span class="italic text-lavender-700">Bella Olhar</span>
                    </span>
                </a>

                <span class="hidden sm:inline-block h-5 w-px bg-lavender-200"></span>

                <div class="hidden sm:flex items-center gap-2">
                    <span class="text-xs font-medium text-zinc-500">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->is_admin)
                        <span class="bg-lavender-100 text-lavender-900 border border-lavender-200 px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase">
                            Admin
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-5 text-sm">
                <a href="/perfil" class="text-zinc-600 hover:text-lavender-700 font-medium transition-colors">Meu Perfil</a>
                <a href="/" class="text-zinc-500 hover:text-lavender-700 transition-colors">Início</a>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="bg-lavender-50 text-lavender-900 border border-lavender-200 px-4 py-2 rounded-full text-xs font-semibold hover:bg-lavender-700 hover:text-white hover:border-lavender-700 transition-all cursor-pointer">
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="relative z-10 flex-1 w-full max-w-6xl mx-auto px-6 py-10 space-y-9">

        <!-- Título Editorial da Área -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 animate-fade-up">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.22em] text-lavender-700">Painel de Atendimento</span>
                <h1 class="font-serif text-4xl font-semibold text-zinc-900 mt-1">
                    Agenda <span class="italic text-lavender-700 font-normal">Exclusiva</span>
                </h1>
            </div>
            <p class="text-xs text-zinc-500">
                Olá, <strong class="text-zinc-700">{{ auth()->user()->name }}</strong> • Gerencie seus horários marcados
            </p>
        </div>

        <!-- Dashboard Estatístico Editorial -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-5 animate-fade-up">
            <div class="bg-white/90 backdrop-blur-md p-6 rounded-3xl border border-lavender-100 shadow-sm hover:shadow-md hover:border-lavender-200 transition-all">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-400">Total Agendado</p>
                    <span class="w-2 h-2 rounded-full bg-lavender-300"></span>
                </div>
                <p class="font-serif text-4xl font-semibold text-zinc-900 mt-2">{{ $totalAgendamentos }}</p>
            </div>

            <div class="bg-gradient-to-br from-lavender-50 to-white p-6 rounded-3xl border border-lavender-200 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold uppercase tracking-widest text-lavender-700">Atendimentos Hoje</p>
                    <span class="w-2 h-2 rounded-full bg-lavender-700 animate-ping"></span>
                </div>
                <p class="font-serif text-4xl font-semibold text-lavender-700 mt-2">{{ $agendamentosHoje }}</p>
            </div>

            <div class="bg-white/90 backdrop-blur-md p-6 rounded-3xl border border-lavender-100 shadow-sm hover:shadow-md hover:border-lavender-200 transition-all">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-400">Valor Estimado</p>
                    <span class="text-lavender-500 text-xs">✦</span>
                </div>
                <p class="font-serif text-4xl font-semibold text-zinc-900 mt-2">R$ {{ number_format($faturamentoEstimado, 2, ',', '.') }}</p>
            </div>
        </section>

        <!-- Formulário de Novo Agendamento -->
        <section class="bg-white/95 backdrop-blur-xl p-7 md:p-9 rounded-[2rem] border border-lavender-100 shadow-xl shadow-lavender-900/5 animate-fade-up">
            <div class="mb-6">
                <span class="text-[11px] font-semibold uppercase tracking-widest text-lavender-700">Reservar Horário</span>
                <h2 class="font-serif text-2xl font-semibold text-zinc-900 mt-0.5">Novo Agendamento</h2>
            </div>

            <form action="/agendar" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Nome da Cliente</label>
                    <input type="text" name="cliente_nome" required value="{{ auth()->user()->name }}"
                        class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">WhatsApp</label>
                    <input type="text" name="cliente_telefone" required placeholder="(85) 99999-9999"
                        class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 placeholder-zinc-400 focus:bg-white focus:outline-none focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Procedimento</label>
                    <select name="servico" required
                        class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
                        <optgroup label="Sobrancelhas">
                            <option value="Design Personalizado">Design Personalizado — R$ 45,00</option>
                            <option value="Design com Henna">Design com Henna — R$ 55,00</option>
                            <option value="Brow Lamination">Brow Lamination — R$ 120,00</option>
                        </optgroup>
                        <optgroup label="Cílios">
                            <option value="Lash Lifting">Lash Lifting — R$ 110,00</option>
                            <option value="Extensão Fio a Fio">Extensão Fio a Fio — R$ 140,00</option>
                            <option value="Volume Brasileiro">Volume Brasileiro — R$ 160,00</option>
                        </optgroup>
                        <optgroup label="Combos VIP">
                            <option value="Combo Olhar Completo">Combo Olhar Completo — R$ 195,00</option>
                            <option value="Combo Brow + Lash">Combo Brow + Lash — R$ 210,00</option>
                        </optgroup>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Data</label>
                        <input type="date" name="data" required
                            class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Horário</label>
                        <input type="time" name="horario" required
                            class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Foto de Referência (opcional)</label>
                    <input type="file" name="foto" accept="image/*"
                        class="w-full text-sm text-zinc-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-lavender-100 file:text-lavender-900 hover:file:bg-lavender-200 transition-all cursor-pointer">
                </div>

                <div class="md:col-span-2 pt-2">
                    <button type="submit"
                        class="btn-shimmer w-full bg-lavender-700 text-white py-3.5 rounded-full text-sm font-semibold tracking-wide hover:bg-lavender-900 transition-all shadow-lg shadow-lavender-500/25 cursor-pointer">
                        Confirmar Agendamento
                    </button>
                </div>
            </form>
        </section>

        <!-- Lista, Busca e Exportação PDF -->
        <section class="space-y-4 animate-fade-up">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-lavender-700">Cronograma</span>
                    <h2 class="font-serif text-2xl font-semibold text-zinc-900">Horários Marcados</h2>
                </div>
                <a href="/agenda/pdf" target="_blank" class="bg-white text-lavender-700 border border-lavender-200 px-5 py-2.5 rounded-full text-xs font-semibold hover:bg-lavender-700 hover:text-white hover:border-lavender-700 transition-all shadow-sm">
                    Exportar PDF
                </a>
            </div>

            <!-- Barra de Busca e Filtro -->
            <form action="/agenda" method="GET" class="bg-white/90 backdrop-blur-md p-4 rounded-3xl border border-lavender-100 shadow-sm flex flex-col md:flex-row gap-3">
                <input type="text" name="busca" value="{{ request('busca') }}" placeholder="Buscar por nome da cliente..."
                    class="flex-1 px-4 py-2.5 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 placeholder-zinc-400 focus:bg-white focus:outline-none focus:border-lavender-500 transition-all">

                <select name="filtro_servico" class="px-4 py-2.5 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 transition-all">
                    <option value="">Todos os procedimentos</option>
                    <option value="Design Personalizado" @selected(request('filtro_servico') == 'Design Personalizado')>Design Personalizado</option>
                    <option value="Design com Henna" @selected(request('filtro_servico') == 'Design com Henna')>Design com Henna</option>
                    <option value="Brow Lamination" @selected(request('filtro_servico') == 'Brow Lamination')>Brow Lamination</option>
                    <option value="Lash Lifting" @selected(request('filtro_servico') == 'Lash Lifting')>Lash Lifting</option>
                    <option value="Extensão Fio a Fio" @selected(request('filtro_servico') == 'Extensão Fio a Fio')>Extensão Fio a Fio</option>
                    <option value="Volume Brasileiro" @selected(request('filtro_servico') == 'Volume Brasileiro')>Volume Brasileiro</option>
                    <option value="Combo Olhar Completo" @selected(request('filtro_servico') == 'Combo Olhar Completo')>Combo Olhar Completo</option>
                    <option value="Combo Brow + Lash" @selected(request('filtro_servico') == 'Combo Brow + Lash')>Combo Brow + Lash</option>
                </select>

                <button type="submit" class="bg-lavender-700 text-white px-6 py-2.5 rounded-full text-xs font-semibold hover:bg-lavender-900 transition-all cursor-pointer">
                    Filtrar
                </button>
                @if(request('busca') || request('filtro_servico'))
                    <a href="/agenda" class="px-4 py-2.5 text-xs font-medium text-zinc-500 hover:text-lavender-700 self-center transition-colors">Limpar</a>
                @endif
            </form>

            <!-- Tabela de Agendamentos -->
            <div class="bg-white/95 backdrop-blur-xl rounded-[2rem] border border-lavender-100 shadow-lg shadow-lavender-900/5 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-lavender-100 text-lavender-900/60 text-[11px] uppercase tracking-widest bg-lavender-50/50">
                            <th class="p-4 pl-6 font-semibold">Ref.</th>
                            <th class="p-4 font-semibold">Data e Hora</th>
                            <th class="p-4 font-semibold">Cliente</th>
                            <th class="p-4 font-semibold">WhatsApp</th>
                            <th class="p-4 font-semibold">Procedimento</th>
                            <th class="p-4 pr-6 text-right font-semibold">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-lavender-50 text-sm">
                        @forelse($agendamentos as $item)
                            <tr class="hover:bg-lavender-50/50 transition-colors">
                                <td class="p-4 pl-6">
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Ref" class="w-11 h-11 object-cover rounded-2xl border border-lavender-200 shadow-sm">
                                    @else
                                        <span class="inline-flex w-11 h-11 items-center justify-center rounded-2xl bg-lavender-50 text-xs text-lavender-300">✦</span>
                                    @endif
                                </td>
                                <td class="p-4 font-semibold text-zinc-900">
                                    {{ \Carbon\Carbon::parse($item->data)->format('d/m/Y') }}
                                    <span class="text-lavender-700 font-normal block sm:inline sm:ml-1">às {{ \Carbon\Carbon::parse($item->horario)->format('H:i') }}</span>
                                </td>
                                <td class="p-4 text-zinc-700 font-medium">{{ $item->cliente_nome }}</td>
                                <td class="p-4 text-zinc-500">{{ $item->cliente_telefone }}</td>
                                <td class="p-4">
                                    <span class="bg-lavender-100/80 text-lavender-900 border border-lavender-200 px-3.5 py-1 rounded-full text-xs font-medium">
                                        {{ $item->servico }}
                                    </span>
                                </td>
                                <td class="p-4 pr-6 text-right space-x-3 text-xs font-semibold">
                                    <a href="/agenda/{{ $item->id }}/editar" class="text-lavender-700 hover:text-lavender-900 underline decoration-lavender-300 underline-offset-4 transition-colors">Editar</a>
                                    <form action="/agenda/{{ $item->id }}" method="POST" class="inline" onsubmit="return confirm('Deseja remover este agendamento?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-zinc-400 hover:text-red-600 transition-colors cursor-pointer">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-12 text-center">
                                    <p class="font-serif text-2xl text-zinc-400">Nenhum horário agendado</p>
                                    <p class="text-xs text-zinc-400 mt-1">Preencha o formulário acima para registrar o primeiro atendimento.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- Faixa Letreiro Contínua no Rodapé -->
    <footer class="relative z-10 mt-12 border-t border-lavender-100 bg-white/70 backdrop-blur-sm py-3.5 overflow-hidden select-none">
        <div class="animate-marquee flex items-center gap-10 text-xs tracking-[0.22em] uppercase text-lavender-900/70 font-medium">
            <span>Studio Bella Olhar</span>
            <span class="text-lavender-500">✦</span>
            <span>Gestão de Agendamentos</span>
            <span class="text-lavender-500">✦</span>
            <span>Design Estratégico</span>
            <span class="text-lavender-500">✦</span>
            <span>Brow Lamination</span>
            <span class="text-lavender-500">✦</span>
            <span>Lash Lifting</span>
            <span class="text-lavender-500">✦</span>
            <span>Volume Brasileiro</span>
            <span class="text-lavender-500">✦</span>
            <!-- Cópia para loop contínuo -->
            <span>Studio Bella Olhar</span>
            <span class="text-lavender-500">✦</span>
            <span>Gestão de Agendamentos</span>
            <span class="text-lavender-500">✦</span>
            <span>Design Estratégico</span>
            <span class="text-lavender-500">✦</span>
            <span>Brow Lamination</span>
            <span class="text-lavender-500">✦</span>
            <span>Lash Lifting</span>
            <span class="text-lavender-500">✦</span>
            <span>Volume Brasileiro</span>
            <span class="text-lavender-500">✦</span>
        </div>
    </footer>

</body>
</html>