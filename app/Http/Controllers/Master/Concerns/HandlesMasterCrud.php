<?php

namespace App\Http\Controllers\Master\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

trait HandlesMasterCrud
{
    abstract protected function modelClass(): string;

    abstract protected function title(): string;

    abstract protected function routePrefix(): string;

    abstract protected function primaryKey(): string;

    abstract protected function searchColumns(): array;

    abstract protected function formFields(): array;

    abstract protected function storeRules(): array;

    abstract protected function updateRules(Model $model): array;

    protected function orderColumn(): string
    {
        return $this->searchColumns()[0] ?? 'created_at';
    }

    public function index(): View
    {
        $model = $this->modelClass();
        $query = $model::query();

        if ($q = request('q')) {
            $query->where(function ($builder) use ($q) {
                foreach ($this->searchColumns() as $column) {
                    $builder->orWhere($column, 'like', "%{$q}%");
                }
            });
        }

        $items = $query->orderBy($this->orderColumn())->paginate(15)->withQueryString();

        return view('master.index', [
            'title' => $this->title(),
            'routePrefix' => $this->routePrefix(),
            'primaryKey' => $this->primaryKey(),
            'items' => $items,
            'columns' => $this->tableColumns(),
            'formFields' => $this->formFields(),
            'searchQuery' => request('q', ''),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $model = $this->modelClass();
        $model::create($request->validate($this->storeRules()));

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->title().' berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $model = $this->modelClass();
        $item = $model::query()->findOrFail($id);

        $item->update($request->validate($this->updateRules($item)));

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->title().' berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $model = $this->modelClass();
            $model::query()->where($this->primaryKey(), $id)->delete();

            return redirect()
                ->route($this->routePrefix().'.index')
                ->with('success', $this->title().' berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()
                    ->route($this->routePrefix().'.index')
                    ->with('error', 'Data tidak dapat dihapus karena masih terhubung dengan transaksi atau modul lain.');
            }
            return redirect()
                ->route($this->routePrefix().'.index')
                ->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer']
        ]);

        try {
            $model = $this->modelClass();
            $model::query()->whereIn($this->primaryKey(), $request->ids)->delete();

            return redirect()
                ->route($this->routePrefix().'.index')
                ->with('success', count($request->ids) . ' ' . $this->title().' berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()
                    ->route($this->routePrefix().'.index')
                    ->with('error', 'Beberapa data tidak dapat dihapus karena masih terhubung dengan transaksi atau modul lain.');
            }
            return redirect()
                ->route($this->routePrefix().'.index')
                ->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    protected function tableColumns(): array
    {
        return collect($this->formFields())
            ->map(fn ($field) => [
                'key' => $field['name'],
                'label' => $field['label'],
            ])
            ->all();
    }
}
