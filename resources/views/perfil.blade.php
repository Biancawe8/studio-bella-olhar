<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil — Studio Bella Olhar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-purple-50/30 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">

    @if(session('sucesso'))
        <div id="toast" class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-purple-400"></span>
            <span>{{ session('sucesso') }}</span>
        </div>
        <script>setTimeout(() => document.getElementById('toast')?.remove(), 4000);</script>
    @endif

    <div class="bg-white p-8 rounded-3xl shadow-sm border border-purple-100 w-full max-w-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-lg font-bold text-slate-900">Meu Perfil</h1>
            <a href="/agenda" class="text-xs font-semibold text-purple-700 hover:underline">← Voltar para Agenda</a>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/perfil" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Nome</label>
                <input type="text" name="name" required value="{{ $user->name }}"
                    class="w-full px-4 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-purple-600">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">E-mail</label>
                <input type="email" name="email" required value="{{ $user->email }}"
                    class="w-full px-4 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-purple-600">
            </div>

            <div class="pt-2 border-t border-slate-100">
                <p class="text-xs text-slate-400 mb-3">Preencha abaixo apenas se desejar alterar sua senha:</p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Nova Senha</label>
                        <input type="password" name="password" placeholder="••••••"
                            class="w-full px-4 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-purple-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Confirmar Nova Senha</label>
                        <input type="password" name="password_confirmation" placeholder="••••••"
                            class="w-full px-4 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-purple-600">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-purple-700 text-white py-3 rounded-xl text-sm font-semibold hover:bg-purple-800 transition">
                Salvar Alterações
            </button>
        </form>
    </div>

</body>
</html>