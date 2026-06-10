<?php

namespace App\Repositories\Interfaces;

use App\Models\Contract;
use Illuminate\Database\Eloquent\Collection;

interface ContractRepositoryInterface
{
    /**
     * Get all contracts.
     *
     * @return Collection<int, Contract>
     */
    public function all(): Collection;

    /**
     * Find a contract by ID.
     */
    public function findById(int $id): ?Contract;

    /**
     * Create a new contract.
     */
    public function create(array $data): Contract;

    /**
     * Update a contract.
     */
    public function update(Contract $contract, array $data): bool;

    /**
     * Delete a contract.
     */
    public function delete(Contract $contract): bool;
}
