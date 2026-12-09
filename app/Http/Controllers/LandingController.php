<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    /** Página de destino de um grupo de anúncios (config/landing.php). */
    public function show(string $slug)
    {
        $lp = config('landing.'.$slug);
        abort_unless($lp, 404);

        $lp += ['slug' => $slug];
        // O script do WhatsApp (novo/partials/whatsapp-ref) usa a letra e a mensagem da página
        view()->share('lpAtual', $lp);

        return view('novo.lp.pagina', ['lp' => $lp]);
    }

    /** Registro do clique no WhatsApp (sendBeacon do script da página). */
    public function clique(Request $request)
    {
        $dados = $request->validate([
            'codigo' => ['required', 'string', 'regex:/^[A-Z0-9]{4,8}$/'],
            'pagina' => ['required', 'string', 'regex:/^[A-Z]$/'],
            'palavra' => ['nullable', 'string', 'max:120'],
            'grupo' => ['nullable', 'string', 'max:30'],
            'gclid' => ['nullable', 'string', 'max:255'],
        ]);

        DB::table('cliques_whatsapp')->insert($dados + ['created_at' => now()]);

        return response()->noContent();
    }

    /** Painel (com login): busca os cliques pelo código da mensagem [Ref: ... K7Q2]. */
    public function painel(Request $request)
    {
        $codigos = $this->codigos($request->query('codigos', ''));
        $cliques = DB::table('cliques_whatsapp')
            ->when($codigos, fn ($q) => $q->whereIn('codigo', $codigos))
            ->orderByDesc('id')->limit($codigos ? 500 : 100)->get();

        return view('novo.lp.painel', ['cliques' => $cliques, 'codigos' => implode(' ', $codigos)]);
    }

    /**
     * CSV de importação de conversões offline do Google Ads ("Conversa qualificada") para
     * os códigos informados. Só entram cliques com gclid.
     */
    public function exportar(Request $request)
    {
        $codigos = $this->codigos($request->query('codigos', ''));
        abort_unless($codigos, 422, 'Informe os códigos.');
        $nome = $request->query('conversao', 'Conversa qualificada');

        $linhas = DB::table('cliques_whatsapp')->whereIn('codigo', $codigos)
            ->whereNotNull('gclid')->where('gclid', '!=', '')
            ->orderBy('id')->get()->unique('codigo');

        $csv = "Parameters:TimeZone=America/Sao_Paulo\n";
        $csv .= "Google Click ID,Conversion Name,Conversion Time,Conversion Value,Conversion Currency\n";
        foreach ($linhas as $l) {
            // A conversa acontece depois do clique; a hora do clique + 1 minuto é sempre válida
            $hora = \Illuminate\Support\Carbon::parse($l->created_at)->addMinute()->timezone('America/Sao_Paulo');
            $csv .= sprintf("%s,%s,%s,,BRL\n", $l->gclid, str_replace(',', ' ', $nome), $hora->format('Y-m-d H:i:s'));
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="conversas-qualificadas-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    /** "K7Q2, abcd x9z8" → ['K7Q2', 'ABCD', 'X9Z8'] */
    private function codigos(string $texto): array
    {
        preg_match_all('/[A-Z0-9]{4,8}/', strtoupper($texto), $m);

        return array_values(array_unique($m[0]));
    }
}
