<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Agendamentos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; }
        h1 { color: #6b21a8; border-bottom: 2px solid #f3e8ff; padding-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { background-color: #faf5ff; color: #6b21a8; text-align: left; padding: 10px; border: 1px solid #e9d5ff; }
        td { padding: 10px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <h1>Studio Bella Olhar — Agenda de Atendimentos</h1>
    <p>Emitido em: {{ date('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Data e Horário</th>
                <th>Cliente</th>
                <th>WhatsApp</th>
                <th>Procedimento</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agendamentos as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->data)->format('d/m/Y') }} às {{ \Carbon\Carbon::parse($item->horario)->format('H:i') }}</td>
                    <td>{{ $item->cliente_nome }}</td>
                    <td>{{ $item->cliente_telefone }}</td>
                    <td>{{ $item->servico }}</td>
                    <td>{{ $item->status ?? 'Confirmado' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Nenhum agendamento encontrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>