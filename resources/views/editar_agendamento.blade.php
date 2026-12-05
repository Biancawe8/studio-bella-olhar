<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Agendamento — Studio Bella Olhar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        @keyframes blobDrift {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            50% { transform: translate(25px, -18px) scale(1.05); }
        }
        .animate-blob { animation: blobDrift 15s ease-in-out infinite; }
    </style>
</head>
<body class="bg-gradient-to-br from-lavender-50 via-white to-lavender-100/60 text-zinc-800 font-sans antialiased min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden">

    <!-- Esferas lavanda suaves no fundo -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-lavender-200/45 blur-3xl animate-blob"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-lavender-200/40 blur-3xl animate-blob" style="animation-delay: 4s;"></div>
    </div>

    <div class="relative z-10 bg-white/95 backdrop-blur-xl p-8 md:p-10 rounded-[2rem] shadow-xl shadow-lavender-900/5 border border-lavender-100 w-full max-w-lg">
        <div class="flex justify-between items-start mb-6">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-lavender-700">Studio Bella Olhar</span>
                <h1 class="font-serif text-3xl font-semibold text-zinc-900 mt-0.5">
                    Editar <span class="italic text-lavender-700 font-normal">Agendamento</span>
                </h1>
            </div>
            <a href="/agenda" class="text-xs font-semibold text-lavender-700 hover:text-lavender-900 bg-lavender-50 border border-lavender-200 px-3.5 py-2 rounded-full transition-colors">
                ← Voltar
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $erro)
                    <p>• {{ $erro }}</p>
                @endforeach
            </div>
        @endif

        <form action="/agenda/{{ $agendamento->id }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Nome da Cliente</label>
                <input type="text" name="cliente_nome" required value="{{ old('cliente_nome', $agendamento->cliente_nome) }}"
                    class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">WhatsApp</label>
                <input type="text" name="cliente_telefone" required value="{{ old('cliente_telefone', $agendamento->cliente_telefone) }}"
                    class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 focus:ring-4 focus:ring-lavender-500/10 transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Procedimento</label>
                    <select name="servico" required
                        class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 transition-all">
                        @php
                            $servicos = [
                                'Design Personalizado' => 'R$ 45,00',
                                'Design com Henna' => 'R$ 55,00',
                                'Brow Lamination' => 'R$ 120,00',
                                'Lash Lifting' => 'R$ 110,00',
                                'Extensão Fio a Fio' => 'R$ 140,00',
                                'Volume Brasileiro' => 'R$ 160,00',
                                'Combo Olhar Completo' => 'R$ 195,00',
                                'Combo Brow + Lash' => 'R$ 210,00',
                            ];
                        @endphp
                        @foreach($servicos as $nome => $preco)
                            <option value="{{ $nome }}" @selected(old('servico', $agendamento->servico) == $nome)>
                                {{ $nome }} — {{ $preco }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Status</label>
                    <select name="status"
                        class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 transition-all">
                        <option value="Confirmado" @selected(old('status', $agendamento->status) == 'Confirmado')>Confirmado</option>
                        <option value="Concluído" @selected(old('status', $agendamento->status) == 'Concluído')>Concluído</option>
                        <option value="Cancelado" @selected(old('status', $agendamento->status) == 'Cancelado')>Cancelado</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Data</label>
                    <input type="date" name="data" required value="{{ old('data', $agendamento->data) }}"
                        class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Horário</label>
                    <input type="time" name="horario" required value="{{ old('horario', \Carbon\Carbon::parse($agendamento->horario)->format('H:i')) }}"
                        class="w-full px-4 py-3 bg-lavender-50/50 border border-lavender-200 rounded-2xl text-sm text-zinc-800 focus:bg-white focus:outline-none focus:border-lavender-500 transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1.5">Alterar Foto (opcional)</label>
                <input type="file" name="foto" accept="image/*"
                    class="w-full text-sm text-zinc-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-lavender-100 file:text-lavender-900 hover:file:bg-lavender-200 transition-all cursor-pointer">
            </div>

            <div class="pt-3">
                <button type="submit"
                    class="w-full bg-lavender-700 text-white py-3.5 rounded-full text-sm font-semibold tracking-wide hover:bg-lavender-900 transition-all shadow-lg shadow-lavender-500/25 cursor-pointer">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>

</body>
</html>