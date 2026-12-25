<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\AssociationRule;
use App\Models\FrequentItemset;
use App\Models\HasilApriori;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Services\AprioriService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AprioriController extends Controller
{
    public function index(): View
    {
        $riwayat = HasilApriori::query()
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('apriori.index', compact('riwayat'));
    }

    public function proses(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'min_support' => ['required', 'numeric', 'min:5', 'max:100'],
            'min_confidence' => ['required', 'numeric', 'min:5', 'max:100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $transaksis = Transaksi::query()
            ->with('detailTransaksi')
            ->where('status', 'selesai')
            ->whereDate('tanggal_transaksi', '>=', $validated['tanggal_mulai'])
            ->whereDate('tanggal_transaksi', '<=', $validated['tanggal_selesai'])
            ->get();

        if ($transaksis->count() < 5) {
            return back()
                ->withInput()
                ->with('error', 'Ditemukan '.$transaksis->count().' transaksi selesai pada periode tersebut. Minimal 5 transaksi diperlukan — periksa rentang tanggal.');
        }

        $transactions = $transaksis->map(fn (Transaksi $t) => [
            'id' => $t->kode_transaksi,
            'items' => $t->detailTransaksi
                ->pluck('id_menu')
                ->map(fn ($id) => 'M'.$id)
                ->unique()
                ->values()
                ->toArray(),
        ])->filter(fn ($t) => count($t['items']) > 0)->values();

        if ($transactions->count() < 5) {
            return back()
                ->withInput()
                ->with('error', 'Hanya '.$transactions->count().' transaksi memiliki item menu. Minimal 5 transaksi dengan detail menu diperlukan.');
        }

        $service = new AprioriService(
            $validated['min_support'] / 100,
            $validated['min_confidence'] / 100
        );

        $result = $service->run($transactions->toArray());
        $menuNames = $this->getMenuNameMap();

        $totalItemset = collect($result['itemsets'])->flatten(1)->count();

        $hasil = DB::transaction(function () use ($validated, $result, $menuNames, $totalItemset, $transactions) {
            $sessionId = 'APR-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -6));

            $hasil = HasilApriori::create([
                'session_id' => $sessionId,
                'judul_analisis' => 'Analisis '.$validated['tanggal_mulai'].' s/d '.$validated['tanggal_selesai'],
                'min_support' => $validated['min_support'],
                'min_confidence' => $validated['min_confidence'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'total_transaksi' => $result['total_transaksi'],
                'total_itemset' => $totalItemset,
                'total_rules' => count($result['rules']),
                'created_by' => Auth::user()->id_user,
            ]);

            foreach ($result['itemsets'] as $level => $itemsets) {
                foreach ($itemsets as $itemsetData) {
                    FrequentItemset::create([
                        'id_hasil' => $hasil->id_hasil,
                        'level_k' => $level,
                        'itemset' => json_encode($itemsetData['itemset']),
                        'nama_itemset' => $this->codesToNames($itemsetData['itemset'], $menuNames),
                        'jumlah_muncul' => $itemsetData['jumlah_muncul'],
                        'nilai_support' => $itemsetData['support'],
                        'support_persen' => $itemsetData['support_persen'],
                    ]);
                }
            }

            foreach ($result['rules'] as $rule) {
                AssociationRule::create([
                    'id_hasil' => $hasil->id_hasil,
                    'antecedent' => json_encode($this->codesToNameArray($rule['antecedent'], $menuNames)),
                    'consequent' => json_encode($this->codesToNameArray($rule['consequent'], $menuNames)),
                    'antecedent_id' => json_encode($rule['antecedent']),
                    'consequent_id' => json_encode($rule['consequent']),
                    'support' => $rule['support'],
                    'confidence' => $rule['confidence'],
                    'lift_ratio' => $rule['lift_ratio'],
                    'support_persen' => $rule['support_persen'],
                    'confidence_persen' => $rule['confidence_persen'],
                ]);
            }

            return $hasil;
        });

        return redirect()
            ->route('analisis.show', $hasil->id_hasil)
            ->with('success', 'Analisis Apriori berhasil diproses.');
    }

    public function show(int $id): View
    {
        $hasil = HasilApriori::query()
            ->with([
                'user',
                'frequentItemsets' => fn ($q) => $q->orderBy('level_k')->orderByDesc('support_persen'),
                'associationRules' => fn ($q) => $q->orderByDesc('lift_ratio'),
            ])
            ->findOrFail($id);

        $topRule = $hasil->associationRules->sortByDesc('confidence')->first();
        $menuTerlaris = $hasil->frequentItemsets
            ->where('level_k', 1)
            ->sortByDesc('support_persen')
            ->take(10);

        return view('apriori.hasil', compact('hasil', 'topRule', 'menuTerlaris'));
    }

    public function export(int $id): Response
    {
        $hasil = HasilApriori::query()
            ->with([
                'user',
                'frequentItemsets' => fn ($q) => $q->orderBy('level_k')->orderByDesc('support_persen'),
                'associationRules' => fn ($q) => $q->orderByDesc('lift_ratio'),
            ])
            ->findOrFail($id);

        $topRule = $hasil->associationRules->sortByDesc('confidence')->first();

        $pdf = Pdf::loadView('laporan.pdf.apriori', compact('hasil', 'topRule'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('analisis-apriori-'.$hasil->id_hasil.'.pdf');
    }

    private function getMenuNameMap(): array
    {
        return Menu::query()
            ->pluck('nama_menu', 'id_menu')
            ->mapWithKeys(fn ($nama, $id) => ['M'.$id => $nama])
            ->toArray();
    }

    private function codesToNames(array $codes, array $menuNames): string
    {
        return implode(', ', $this->codesToNameArray($codes, $menuNames));
    }

    private function codesToNameArray(array $codes, array $menuNames): array
    {
        return array_map(
            fn ($code) => $menuNames[$code] ?? $code,
            $codes
        );
    }
}
