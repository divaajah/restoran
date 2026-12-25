<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Analisis Association Rules</title>
    <style>
        body { font-family: Georgia, 'Times New Roman', serif; font-size: 11px; color: #333; margin: 24px; }
        h1 { font-size: 18px; margin: 0 0 6px 0; color: #ea580c; }
        h2 { font-size: 13px; margin: 16px 0 6px 0; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        .meta { font-size: 10px; color: #666; margin-bottom: 14px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; font-size: 10px; }
        .summary td { border: none; padding: 3px 0; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .interpretasi { margin-top: 12px; font-size: 10px; color: #555; font-style: italic; line-height: 1.5; }
        .footer { margin-top: 20px; font-size: 10px; color: #888; }
    </style>
</head>
<body>
    <h1>Laporan Analisis Association Rules</h1>
    <p class="meta">
        <strong>{{ config('app.name') }}</strong><br>
        Parameter: Min Support {{ $hasil->min_support }}% | Min Confidence {{ $hasil->min_confidence }}%<br>
        Periode data: {{ $hasil->tanggal_mulai->format('d/m/Y') }} – {{ $hasil->tanggal_selesai->format('d/m/Y') }}<br>
        Tanggal cetak: {{ now()->format('d/m/Y H:i') }}
    </p>

    <table class="summary">
        <tr><td width="200"><strong>Total Transaksi Dianalisis</strong></td><td>{{ $hasil->total_transaksi }}</td></tr>
        <tr><td><strong>Total Frequent Itemsets</strong></td><td>{{ $hasil->total_itemset }}</td></tr>
        <tr><td><strong>Total Association Rules</strong></td><td>{{ $hasil->total_rules }}</td></tr>
    </table>

    @if ($topRule ?? null)
        <p style="margin-top:12px; padding:8px; background:#fff7ed; border:1px solid #fdba74;">
            <strong>Rekomendasi:</strong>
            {{ implode(', ', json_decode($topRule->antecedent, true)) }}
            → {{ implode(', ', json_decode($topRule->consequent, true)) }}
            (Confidence {{ $topRule->confidence_persen }}%)
        </p>
    @endif

    <h2>Frequent Itemsets</h2>
    <table>
        <thead>
            <tr>
                <th class="text-center">Level K</th>
                <th>Itemset</th>
                <th class="text-center">Frekuensi</th>
                <th class="text-right">Support %</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hasil->frequentItemsets as $itemset)
                <tr>
                    <td class="text-center">{{ $itemset->level_k }}</td>
                    <td>{{ $itemset->nama_itemset }}</td>
                    <td class="text-center">{{ $itemset->jumlah_muncul }}</td>
                    <td class="text-right">{{ $itemset->support_persen }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Association Rules</h2>
    <table>
        <thead>
            <tr>
                <th>IF (Antecedent)</th>
                <th>THEN (Consequent)</th>
                <th class="text-right">Support %</th>
                <th class="text-right">Confidence %</th>
                <th class="text-center">Lift</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($hasil->associationRules as $rule)
                <tr>
                    <td>{{ implode(', ', json_decode($rule->antecedent, true)) }}</td>
                    <td>{{ implode(', ', json_decode($rule->consequent, true)) }}</td>
                    <td class="text-right">{{ $rule->support_persen }}%</td>
                    <td class="text-right">{{ $rule->confidence_persen }}%</td>
                    <td class="text-center">{{ $rule->lift_ratio }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="interpretasi">
        <strong>Interpretasi:</strong> Lift &gt; 1 menunjukkan hubungan positif antara item antecedent dan consequent
        (kemungkinan consequent meningkat ketika antecedent dibeli). Lift = 1 menunjukkan independensi.
        Lift &lt; 1 menunjukkan hubungan negatif. Confidence mengukur seberapa sering consequent muncul
        ketika antecedent sudah terpenuhi dalam transaksi.
    </p>

    <div class="footer">
        Diproses oleh: {{ $hasil->user?->nama ?? '-' }} | ID Analisis: #{{ $hasil->id_hasil }}
    </div>
</body>
</html>
