<?php

namespace App\Services\Compliance;

use App\Models\Customer;
use App\Models\SanctionsScreening;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SanctionsService
{
    private array $sanctionsLists = [];

    /**
     * Upload and parse a sanctions list CSV file.
     * Expected CSV columns: name, alias, list_source, entry_date
     */
    public function uploadList(string $filePath, string $listType): array
    {
        $storagePath = "sanctions-lists/{$listType}_" . now()->format('Ymd_His') . '.csv';
        Storage::disk('local')->put($storagePath, file_get_contents($filePath));

        $entries = $this->parseCsv($filePath);

        return [
            'list_type' => $listType,
            'entries_loaded' => count($entries),
            'storage_path' => $storagePath,
            'uploaded_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Screen a customer against all loaded sanctions lists.
     */
    public function screenCustomer(string $customerId, string $screeningType = 'ONBOARDING'): SanctionsScreening
    {
        $customer = Customer::findOrFail($customerId);
        $fullName = strtolower($customer->full_name);

        // Load all sanctions list files
        $lists = $this->getActiveLists();
        $listsChecked = array_keys($lists);
        $matches = [];

        foreach ($lists as $listName => $entries) {
            foreach ($entries as $entry) {
                $entryName = strtolower($entry['name'] ?? '');
                $entryAlias = strtolower($entry['alias'] ?? '');

                // Fuzzy matching: check if customer name contains or is contained in entry
                if (
                    $this->isNameMatch($fullName, $entryName) ||
                    ($entryAlias && $this->isNameMatch($fullName, $entryAlias))
                ) {
                    $matches[] = [
                        'list' => $listName,
                        'matched_name' => $entry['name'],
                        'matched_alias' => $entry['alias'] ?? null,
                        'score' => $this->calculateMatchScore($fullName, $entryName),
                    ];
                }
            }
        }

        $result = empty($matches) ? 'CLEAR' : 'POTENTIAL_MATCH';

        // Create screening record
        $screening = SanctionsScreening::create([
            'customer_id' => $customerId,
            'screening_date' => now(),
            'screening_type' => $screeningType,
            'lists_checked' => $listsChecked,
            'result' => $result,
            'match_details' => empty($matches) ? null : $matches,
            'created_at' => now(),
        ]);

        // Update customer sanctions status
        if ($result === 'POTENTIAL_MATCH') {
            $customer->update(['sanctions_status' => 'FLAGGED', 'sanctions_last_screened' => now()]);
        } else {
            $customer->update(['sanctions_status' => 'CLEAR', 'sanctions_last_screened' => now()]);
        }

        return $screening;
    }

    /**
     * Compliance officer reviews a screening match.
     */
    public function reviewMatch(string $screeningId, string $decision, string $reviewedBy): SanctionsScreening
    {
        $screening = SanctionsScreening::findOrFail($screeningId);

        $screening->update([
            'reviewed_by' => $reviewedBy,
            'review_date' => now(),
            'review_decision' => $decision, // CLEARED, BLOCKED, ESCALATED
        ]);

        // Update customer status based on decision
        $newStatus = match ($decision) {
            'CLEARED' => 'CLEAR',
            'BLOCKED' => 'BLOCKED',
            'ESCALATED' => 'FLAGGED',
            default => 'FLAGGED',
        };

        Customer::where('customer_id', $screening->customer_id)
            ->update(['sanctions_status' => $newStatus]);

        return $screening->fresh();
    }

    public function getScreeningHistory(string $customerId): \Illuminate\Database\Eloquent\Collection
    {
        return SanctionsScreening::where('customer_id', $customerId)
            ->orderByDesc('screening_date')
            ->get();
    }

    private function getActiveLists(): array
    {
        $files = Storage::disk('local')->files('sanctions-lists');
        $lists = [];

        foreach ($files as $file) {
            $listName = pathinfo($file, PATHINFO_FILENAME);
            $listName = preg_replace('/_\d{8}_\d{6}$/', '', $listName);
            $content = Storage::disk('local')->get($file);
            $lists[$listName] = $this->parseCsvContent($content);
        }

        return $lists;
    }

    private function parseCsv(string $filePath): array
    {
        $content = file_get_contents($filePath);
        return $this->parseCsvContent($content);
    }

    private function parseCsvContent(string $content): array
    {
        $lines = array_filter(explode("\n", $content));
        $entries = [];
        $headers = null;

        foreach ($lines as $line) {
            $row = str_getcsv($line);
            if (!$headers) {
                $headers = array_map('strtolower', array_map('trim', $row));
                continue;
            }
            if (count($row) >= count($headers)) {
                $entries[] = array_combine($headers, array_slice($row, 0, count($headers)));
            }
        }

        return $entries;
    }

    private function isNameMatch(string $customerName, string $entryName): bool
    {
        if (empty($entryName)) return false;

        // Exact match
        if ($customerName === $entryName) return true;

        // Contains match (either direction)
        if (Str::contains($customerName, $entryName) || Str::contains($entryName, $customerName)) {
            return true;
        }

        // Levenshtein distance (for typo tolerance)
        $distance = levenshtein($customerName, $entryName);
        $maxLength = max(strlen($customerName), strlen($entryName));

        return $maxLength > 0 && ($distance / $maxLength) < 0.2; // 80% similarity threshold
    }

    private function calculateMatchScore(string $customerName, string $entryName): float
    {
        similar_text($customerName, $entryName, $percent);
        return round($percent, 2);
    }
}
