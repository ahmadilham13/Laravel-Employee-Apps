<?php

namespace App\Repositories\Eloquent;

use App\Models\Contract;
use App\Repositories\Interfaces\ContractRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ContractRepository implements ContractRepositoryInterface
{
    /**
     * Get all contracts.
     */
    public function all(): Collection
    {
        return Contract::withCount('users')->get();
    }

    /**
     * Find a contract by ID.
     */
    public function findById(int $id): ?Contract
    {
        return Contract::withCount('users')->find($id);
    }

    /**
     * Create a new contract.
     */
    public function create(array $data): Contract
    {
        return Contract::create($data);
    }

    /**
     * Update an existing contract.
     */
    public function update(Contract $contract, array $data): bool
    {
        return $contract->update($data);
    }

    /**
     * Delete a contract.
     */
    public function delete(Contract $contract): bool
    {
        return $contract->delete();
    }
}
