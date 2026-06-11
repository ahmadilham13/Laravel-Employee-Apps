<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ContractService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContractController extends Controller
{
    /**
     * Create a new ContractController instance.
     */
    public function __construct(
        protected ContractService $contractService
    ) {}

    /**
     * Display a listing of contracts.
     */
    public function index(): View
    {
        $contracts = $this->contractService->allContracts();

        return view('admin.contracts.index', compact('contracts'));
    }

    /**
     * Show the form for creating a new contract.
     */
    public function create(): View
    {
        return view('admin.contracts.create');
    }

    /**
     * Store a newly created contract in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'work_type' => ['required', 'in:WFO,WFH,WFA'],
            'checkin_start' => ['required', 'date_format:H:i'],
            'checkin_end' => ['required', 'date_format:H:i'],
            'checkout_time' => ['required', 'date_format:H:i'],
            'working_hours_per_day' => ['required', 'integer', 'min:1'],
            'break_start' => ['nullable', 'date_format:H:i'],
            'break_end' => ['nullable', 'date_format:H:i', 'after:break_start'],
        ]);

        $this->contractService->createContract($validated);

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Contract created successfully.');
    }

    /**
     * Show the form for editing the specified contract.
     */
    public function edit(int $id): View
    {
        $contract = $this->contractService->getContract($id);

        return view('admin.contracts.edit', compact('contract'));
    }

    /**
     * Update the specified contract in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'work_type' => ['required', 'in:WFO,WFH,WFA'],
            'checkin_start' => ['required', 'date_format:H:i'],
            'checkin_end' => ['required', 'date_format:H:i'],
            'checkout_time' => ['required', 'date_format:H:i'],
            'working_hours_per_day' => ['required', 'integer', 'min:1'],
            'break_start' => ['nullable', 'date_format:H:i'],
            'break_end' => ['nullable', 'date_format:H:i', 'after:break_start'],
        ]);

        $this->contractService->updateContract($id, $validated);

        return redirect()->route('admin.contracts.index')
            ->with('success', 'Contract updated successfully.');
    }

    /**
     * Remove the specified contract from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->contractService->deleteContract($id);

            return redirect()->route('admin.contracts.index')
                ->with('success', 'Contract deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('admin.contracts.index')
                ->with('error', $e->getMessage());
        }
    }
}
