<?php
namespace App\Kan\Workflow;
/**
 * Implement using inspected ERP models, real scope/authorization and the same row lock on
 * ALL material mutation and irreversible action paths. No HTTP-supplied snapshot or amount.
 */
interface DocumentAdapter
{
    public function load(int $id, bool $lock);
    public function canSubmit($document, $user): bool;
    public function makerId($document): int;
    public function reference($document): string;
    public function currency($document): ?string;
    public function amount($document): ?string;
    public function snapshot($document): array;
}
