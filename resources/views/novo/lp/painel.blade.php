{{-- Painel simples (com login): cole os códigos das mensagens que viraram conversa
     qualificada e baixe o CSV para importar no Google Ads (Metas > Conversões > Uploads). --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Cliques no WhatsApp</title>
    <style>
        body { font: 15px/1.5 system-ui, sans-serif; margin: 24px; color: #24041f; }
        input[type=text] { width: min(520px, 100%); padding: 8px; }
        button, .botao { padding: 8px 14px; background: #590854; color: #fff; border: 0; border-radius: 6px; text-decoration: none; }
        table { border-collapse: collapse; margin-top: 20px; width: 100%; }
        th, td { border-bottom: 1px solid #ddd; padding: 6px 8px; text-align: left; font-size: 14px; }
        td.gclid { max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    </style>
</head>
<body>
    <h1>Cliques no WhatsApp</h1>
    <p>Cole os códigos das mensagens (o fim de "[Ref: A-palavra <strong>K7Q2</strong>]") que viraram conversa qualificada.</p>
    <form method="get" action="{{ route('lp.painel') }}">
        <input type="text" name="codigos" value="{{ $codigos }}" placeholder="K7Q2 ABCD ...">
        <button type="submit">Buscar</button>
        @if ($codigos)
            <a class="botao" href="{{ route('lp.exportar', ['codigos' => $codigos]) }}">Baixar CSV para o Google Ads</a>
        @endif
    </form>
    <table>
        <thead><tr><th>Data</th><th>Código</th><th>Página</th><th>Palavra</th><th>Grupo</th><th>gclid</th></tr></thead>
        <tbody>
            @forelse ($cliques as $c)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($c->created_at)->timezone('America/Sao_Paulo')->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $c->codigo }}</strong></td>
                    <td>{{ $c->pagina }}</td>
                    <td>{{ $c->palavra }}</td>
                    <td>{{ $c->grupo }}</td>
                    <td class="gclid">{{ $c->gclid ?: 'sem gclid' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Nenhum clique encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
