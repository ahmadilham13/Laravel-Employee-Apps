<?php

namespace App\Services;

use App\Models\Contract;
use App\Repositories\Interfaces\ContractRepositoryInterface;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class ContractService
{
    public function __construct(
        protected ContractRepositoryInterface $contractRepository
    ) {}

    /**
     * Get all contracts.
     *
     * @return Collection<int, Contract>
     */
    public function allContracts(): Collection
    {
        return $this->contractRepository->all();
    }

    /**
     * Find a contract by ID.
     */
    public function getContract(int $id): Contract
    {
        $contract = $this->contractRepository->findById($id);
        if (! $contract) {
            throw new Exception('Contract not found.');
        }

        return $contract;
    }

    /**
     * Create a new contract.
     */
    public function createContract(array $data): Contract
    {
        return $this->contractRepository->create($data);
    }

    /**
     * Update a contract.
     */
    public function updateContract(int $id, array $data): bool
    {
        $contract = $this->getContract($id);

        return $this->contractRepository->update($contract, $data);
    }

    /**
     * Delete a contract.
     */
    public function deleteContract(int $id): bool
    {
        $contract = $this->getContract($id);

        if ($contract->users_count > 0) {
            throw new Exception("Cannot delete contract. It is currently assigned to {$contract->users_count} user(s).");
        }

        return $this->contractRepository->delete($contract);
    }
}
