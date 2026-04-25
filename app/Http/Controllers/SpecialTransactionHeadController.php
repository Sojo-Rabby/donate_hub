<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSpecialTransactionHeadRequest;
use App\Models\SpecialTransactionHead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SpecialTransactionHeadController extends Controller
{
    public function index(): View
    {
        return view('special-transaction-heads.index', [
            'heads' => SpecialTransactionHead::query()
                ->orderBy('order_number')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('special-transaction-heads.create');
    }

    public function store(StoreSpecialTransactionHeadRequest $request): RedirectResponse
    {
        SpecialTransactionHead::query()->create($request->validated());

        return redirect()
            ->route('special-transaction-heads.index')
            ->with('success', 'Special transaction head added successfully.');
    }

    public function edit(SpecialTransactionHead $specialTransactionHead): View
    {
        return view('special-transaction-heads.edit', [
            'head' => $specialTransactionHead,
        ]);
    }

    public function update(StoreSpecialTransactionHeadRequest $request, SpecialTransactionHead $specialTransactionHead): RedirectResponse
    {
        $specialTransactionHead->update($request->validated());

        return redirect()
            ->route('special-transaction-heads.index')
            ->with('success', 'Special transaction head updated successfully.');
    }

    public function destroy(SpecialTransactionHead $specialTransactionHead): RedirectResponse
    {
        $specialTransactionHead->delete();

        return redirect()
            ->route('special-transaction-heads.index')
            ->with('success', 'Special transaction head deleted successfully.');
    }

    public function toggleStatus(SpecialTransactionHead $specialTransactionHead): RedirectResponse
    {
        $specialTransactionHead->update([
            'is_active' => ! $specialTransactionHead->is_active,
        ]);

        return redirect()
            ->route('special-transaction-heads.index')
            ->with('success', 'Special transaction head status updated successfully.');
    }

    public function moveUp(SpecialTransactionHead $specialTransactionHead): RedirectResponse
    {
        $previous = SpecialTransactionHead::query()
            ->where('order_number', '<', $specialTransactionHead->order_number)
            ->orderByDesc('order_number')
            ->orderByDesc('id')
            ->first();

        if ($previous) {
            DB::transaction(function () use ($specialTransactionHead, $previous) {
                $currentOrder = $specialTransactionHead->order_number;
                $specialTransactionHead->update(['order_number' => $previous->order_number]);
                $previous->update(['order_number' => $currentOrder]);
            });
        }

        return redirect()->route('special-transaction-heads.index');
    }

    public function moveDown(SpecialTransactionHead $specialTransactionHead): RedirectResponse
    {
        $next = SpecialTransactionHead::query()
            ->where('order_number', '>', $specialTransactionHead->order_number)
            ->orderBy('order_number')
            ->orderBy('id')
            ->first();

        if ($next) {
            DB::transaction(function () use ($specialTransactionHead, $next) {
                $currentOrder = $specialTransactionHead->order_number;
                $specialTransactionHead->update(['order_number' => $next->order_number]);
                $next->update(['order_number' => $currentOrder]);
            });
        }

        return redirect()->route('special-transaction-heads.index');
    }
}
