<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AgendamentoController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Agendamento::query();

        if (!$user->is_admin) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('busca')) {
            $query->where('cliente_nome', 'like', '%' . $request->busca . '%');
        }

        if ($request->filled('filtro_servico')) {
            $query->where('servico', $request->filtro_servico);
        }

        $agendamentos = $query->orderBy('data', 'asc')->orderBy('horario', 'asc')->get();

        $totalAgendamentos = $agendamentos->count();
        $agendamentosHoje = $agendamentos->where('data', date('Y-m-d'))->count();
        $faturamentoEstimado = $agendamentos->sum(function ($item) {
            return match ($item->servico) {'Design Personalizado' => 45,
                'Design com Henna' => 55,
                'Brow Lamination' => 120,
                'Lash Lifting' => 110,
                'Extensão Fio a Fio' => 140,
                'Volume Brasileiro' => 160,
                'Combo Olhar Completo' => 195,
                'Combo Brow + Lash' => 210,
                default => 0,
            };
        });

        return view('agenda', compact('agendamentos', 'totalAgendamentos', 'agendamentosHoje', 'faturamentoEstimado'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'cliente_nome' => 'required|string|max:255',
            'cliente_telefone' => 'required|string|max:20',
            'servico' => 'required|string',
            'data' => 'required|date',
            'horario' => 'required',
            'status' => 'nullable|string',
            'observacoes' => 'nullable|string|max:500',
            'foto' => 'nullable|image|max:2048',
        ]);

        $dados['user_id'] = Auth::id();
        $dados['status'] = $dados['status'] ?? 'Confirmado';

        if ($request->hasFile('foto')) {
            $dados['foto'] = $request->file('foto')->store('referencias', 'public');
        }

        Agendamento::create($dados);

        return back()->with('sucesso', 'Horário agendado com sucesso!');
    }

    public function edit(Agendamento $agendamento)
    {
        if (!Auth::user()->is_admin && $agendamento->user_id !== Auth::id()) {
            abort(403);
        }

        return view('editar_agendamento', compact('agendamento'));
    }

    public function update(Request $request, Agendamento $agendamento)
    {
        if (!Auth::user()->is_admin && $agendamento->user_id !== Auth::id()) {
            abort(403);
        }

        $dados = $request->validate([
            'cliente_nome' => 'required|string|max:255',
            'cliente_telefone' => 'required|string|max:20',
            'servico' => 'required|string',
            'data' => 'required|date',
            'horario' => 'required',
            'status' => 'required|string',
            'observacoes' => 'nullable|string|max:500',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($agendamento->foto) {
                Storage::disk('public')->delete($agendamento->foto);
            }
            $dados['foto'] = $request->file('foto')->store('referencias', 'public');
        }

        $agendamento->update($dados);

        return redirect('/agenda')->with('sucesso', 'Agendamento atualizado com sucesso!');
    }

    public function destroy(Agendamento $agendamento)
    {
        if (!Auth::user()->is_admin && $agendamento->user_id !== Auth::id()) {
            abort(403);
        }

        if ($agendamento->foto) {
            Storage::disk('public')->delete($agendamento->foto);
        }

        $agendamento->delete();

        return back()->with('sucesso', 'Agendamento removido da agenda.');
    }

    public function exportarPdf()
    {
        $user = Auth::user();
        $query = Agendamento::query();

        if (!$user->is_admin) {
            $query->where('user_id', $user->id);
        }

        $agendamentos = $query->orderBy('data', 'asc')->orderBy('horario', 'asc')->get();
        $pdf = Pdf::loadView('pdf_agenda', compact('agendamentos'));

        return $pdf->download('agenda-studio-bella-olhar.pdf');
    }
}