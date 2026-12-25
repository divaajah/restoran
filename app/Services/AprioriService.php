<?php

namespace App\Services;

class AprioriService
{
    private float $minSupport;

    private float $minConfidence;

    private int $totalTransaksi = 0;

    private array $transactions = [];

    private array $frequentItemsets = [];

    public function __construct(float $minSupport, float $minConfidence)
    {
        $this->minSupport = $minSupport;
        $this->minConfidence = $minConfidence;
    }

    public function run(array $transactions): array
    {
        $this->transactions = $transactions;
        $this->totalTransaksi = count($transactions);
        $this->frequentItemsets = [];

        if ($this->totalTransaksi === 0) {
            return ['itemsets' => [], 'rules' => [], 'total_transaksi' => 0];
        }

        $l1 = $this->generateL1();
        if (empty($l1)) {
            return ['itemsets' => [], 'rules' => [], 'total_transaksi' => $this->totalTransaksi];
        }

        $this->frequentItemsets[1] = $l1;
        $k = 2;
        $prevL = $l1;

        while (true) {
            $candidates = $this->generateCandidates($prevL, $k);
            $lk = $this->pruneBySupport($candidates);

            if (empty($lk)) {
                break;
            }

            $this->frequentItemsets[$k] = $lk;
            $prevL = $lk;
            $k++;
        }

        $rules = $this->generateRules();

        return [
            'itemsets' => $this->frequentItemsets,
            'rules' => $rules,
            'total_transaksi' => $this->totalTransaksi,
        ];
    }

    private function generateL1(): array
    {
        $counts = [];

        foreach ($this->transactions as $transaction) {
            foreach (array_unique($transaction['items']) as $item) {
                $counts[$item] = ($counts[$item] ?? 0) + 1;
            }
        }

        $result = [];

        foreach ($counts as $item => $count) {
            $support = $count / $this->totalTransaksi;
            if ($support >= $this->minSupport) {
                $result[] = [
                    'itemset' => [$item],
                    'jumlah_muncul' => $count,
                    'support' => round($support, 4),
                    'support_persen' => round($support * 100, 2),
                ];
            }
        }

        usort($result, fn ($a, $b) => $b['support'] <=> $a['support']);

        return $result;
    }

    private function generateCandidates(array $prevL, int $k): array
    {
        $candidates = [];
        $count = count($prevL);

        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $itemset1 = $prevL[$i]['itemset'];
                $itemset2 = $prevL[$j]['itemset'];

                if ($k === 2) {
                    $candidate = array_values(array_unique(array_merge($itemset1, $itemset2)));
                    sort($candidate);
                } else {
                    $prefix1 = array_slice($itemset1, 0, $k - 2);
                    $prefix2 = array_slice($itemset2, 0, $k - 2);

                    if ($prefix1 !== $prefix2) {
                        continue;
                    }

                    $candidate = array_values(array_unique(array_merge($itemset1, $itemset2)));
                    sort($candidate);
                }

                if (count($candidate) !== $k) {
                    continue;
                }

                if ($this->isDuplicate($candidates, $candidate)) {
                    continue;
                }

                if ($this->allSubsetsFrequent($candidate, $prevL)) {
                    $candidates[] = ['itemset' => $candidate];
                }
            }
        }

        return $candidates;
    }

    private function pruneBySupport(array $candidates): array
    {
        $result = [];

        foreach ($candidates as $candidate) {
            $itemset = $candidate['itemset'];
            $count = 0;

            foreach ($this->transactions as $transaction) {
                $transactionItems = array_unique($transaction['items']);
                if (empty(array_diff($itemset, $transactionItems))) {
                    $count++;
                }
            }

            $support = $count / $this->totalTransaksi;
            if ($support >= $this->minSupport) {
                $result[] = [
                    'itemset' => $itemset,
                    'jumlah_muncul' => $count,
                    'support' => round($support, 4),
                    'support_persen' => round($support * 100, 2),
                ];
            }
        }

        usort($result, fn ($a, $b) => $b['support'] <=> $a['support']);

        return $result;
    }

    private function generateRules(): array
    {
        $allRules = [];

        foreach ($this->frequentItemsets as $level => $itemsets) {
            if ($level < 2) {
                continue;
            }

            foreach ($itemsets as $itemsetData) {
                $allRules = array_merge($allRules, $this->extractRules($itemsetData));
            }
        }

        // Lift tetap dipakai untuk pengurutan (menampilkan rule "terkuat" di atas),
        // tapi TIDAK dipakai sebagai syarat penolakan rule (lihat extractRules()).
        usort($allRules, fn ($a, $b) => $b['lift_ratio'] <=> $a['lift_ratio']);

        return $allRules;
    }

    private function extractRules(array $itemsetData): array
    {
        $itemset = $itemsetData['itemset'];
        $n = count($itemset);
        $rules = [];
        $maxMask = (1 << $n) - 1;

        for ($mask = 1; $mask < $maxMask; $mask++) {

            $antecedent = [];
            $consequent = [];

            for ($i = 0; $i < $n; $i++) {
                if ($mask & (1 << $i)) {
                    $antecedent[] = $itemset[$i];
                } else {
                    $consequent[] = $itemset[$i];
                }
            }

            if (empty($antecedent) || empty($consequent)) {
                continue;
            }

            sort($antecedent);
            sort($consequent);

            $suppAntec = $this->getSupport($antecedent);
            $suppConseq = $this->getSupport($consequent);
            $suppUnion = $itemsetData['support'];

            if ($suppAntec <= 0) {
                continue;
            }

            $confidence = $suppUnion / $suppAntec;
            $lift = $suppConseq > 0 ? $confidence / $suppConseq : 0;

            // PERUBAHAN: filter "|| $lift <= 1" DIHAPUS.
            // Rule hanya disaring berdasarkan minimum confidence (sesuai Apriori standar).
            // Lift tetap dihitung dan disertakan di output sebagai informasi tambahan
            // untuk menilai kekuatan/arah korelasi rule (lift > 1 = positif, = 1 = independen,
            // < 1 = negatif), bukan sebagai syarat lolos/tidaknya rule.
            if ($confidence < $this->minConfidence) {
                continue;
            }

            $rules[] = [
                'antecedent' => $antecedent,
                'consequent' => $consequent,
                'support' => round($suppUnion, 4),
                'confidence' => round($confidence, 4),
                'lift_ratio' => round($lift, 4),
                'support_persen' => round($suppUnion * 100, 2),
                'confidence_persen' => round($confidence * 100, 2),
            ];
        }

        return $rules;
    }

    private function getSupport(array $itemset): float
    {
        sort($itemset);
        $key = $this->itemsetKey($itemset);

        foreach ($this->frequentItemsets as $itemsets) {
            foreach ($itemsets as $data) {
                if ($this->itemsetKey($data['itemset']) === $key) {
                    return $data['support'];
                }
            }
        }

        $count = 0;
        foreach ($this->transactions as $transaction) {
            $transactionItems = array_unique($transaction['items']);
            if (empty(array_diff($itemset, $transactionItems))) {
                $count++;
            }
        }

        return $this->totalTransaksi > 0 ? $count / $this->totalTransaksi : 0;
    }

    private function allSubsetsFrequent(array $candidate, array $prevL): bool
    {
        $k = count($candidate);
        $subsets = $this->getSubsets($candidate, $k - 1);
        $prevKeys = array_map(fn ($l) => $this->itemsetKey($l['itemset']), $prevL);

        foreach ($subsets as $subset) {
            if (! in_array($this->itemsetKey($subset), $prevKeys, true)) {
                return false;
            }
        }

        return true;
    }

    private function getSubsets(array $items, int $size): array
    {
        $result = [];
        $this->combineSubsets($items, $size, 0, [], $result);

        return $result;
    }

    private function combineSubsets(array $items, int $size, int $start, array $current, array &$result): void
    {
        if (count($current) === $size) {
            $subset = $current;
            sort($subset);
            $result[] = $subset;

            return;
        }

        for ($i = $start; $i < count($items); $i++) {
            $current[] = $items[$i];
            $this->combineSubsets($items, $size, $i + 1, $current, $result);
            array_pop($current);
        }
    }

    private function isDuplicate(array $list, array $candidate): bool
    {
        $key = $this->itemsetKey($candidate);

        foreach ($list as $item) {
            $itemset = $item['itemset'] ?? $item;
            if ($this->itemsetKey($itemset) === $key) {
                return true;
            }
        }

        return false;
    }

    private function itemsetKey(array $itemset): string
    {
        $sorted = $itemset;
        sort($sorted);

        return implode('|', $sorted);
    }
}