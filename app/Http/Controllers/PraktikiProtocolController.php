<?php

namespace App\Http\Controllers;

use App\Config;
use App\ExternalProtocolRef;
use App\Protocol;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PraktikiProtocolController extends Controller
{
    /**
     * POST /api/protokollo
     *
     * Δέχεται τα πεδία του praktiki (form data):
     * subject, party, email, direction, ext_source, ext_id, notify.
     * Επιστρέφει code / year / number / entry_date / subject.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'party' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'direction' => 'nullable|in:in,out',
            'ext_source' => 'nullable|string|max:50',
            'ext_id' => 'nullable|string|max:191',
            'fakelos' => 'nullable|string|max:255',
        ]);

        $direction = $data['direction'] ?? 'in';
        $extSource = trim((string) ($data['ext_source'] ?? ''));
        $extId = trim((string) ($data['ext_id'] ?? ''));

        // Idempotency: ίδιο ext_source/ext_id -> ίδιος αριθμός πρωτοκόλλου.
        $existing = $this->findExisting($extSource, $extId);
        if ($existing) {
            return $this->responseFor($existing, 'success');
        }

        $etos = $this->activeYear();
        $userId = (int) config('services.praktiki.user_id', 6);

        if (!User::whereKey($userId)->exists()) {
            return response()->json([
                'error' => 'Ο χρήστης PRAKTIKI_USER_ID=' . $userId . ' δεν υπάρχει.',
            ], 500);
        }

        $subject = trim((string) $data['subject']);
        $party = trim((string) ($data['party'] ?? ''));
        $fakelos = $this->folderFor($extId, $data['fakelos'] ?? null);
        $today = Carbon::now()->format('Ymd');

        $attempts = 0;

        while (true) {
            $attempts++;

            try {
                $protocol = DB::transaction(function () use (
                    $extSource, $extId, $etos, $userId, $subject, $party,
                    $direction, $fakelos, $today
                ) {
                    // Ξαναέλεγχος μέσα στο transaction για ταυτόχρονα αιτήματα.
                    $existing = $this->findExisting($extSource, $extId, true);
                    if ($existing) {
                        return $existing;
                    }

                    $fields = [
                        'user_id' => $userId,
                        'protocolnum' => $this->nextProtocolNumber($etos),
                        'protocoldate' => $today,
                        'etos' => $etos,
                        'fakelos' => $fakelos,
                        'thema' => $subject,
                    ];

                    if ($direction === 'out') {
                        $fields['out_date'] = $today;
                        $fields['out_to'] = $party;
                        $fields['out_perilipsi'] = $subject;
                    } else {
                        $fields['in_date'] = $today;
                        $fields['in_topos_ekdosis'] = (string) config('services.praktiki.topos_ekdosis');
                        $fields['in_arxi_ekdosis'] = $party;
                        $fields['in_paraliptis'] = (string) Config::getConfigValueOf('ipiresiasName');
                        $fields['in_perilipsi'] = $subject;
                    }

                    $protocol = Protocol::create($fields);

                    if ($extSource !== '' && $extId !== '') {
                        ExternalProtocolRef::create([
                            'protocol_id' => $protocol->id,
                            'source' => $extSource,
                            'external_id' => $extId,
                        ]);
                    }

                    return $protocol;
                });

                Log::info('Praktiki protocol issued', [
                    'protocol_id' => $protocol->id,
                    'code' => $protocol->etos . '/' . $protocol->protocolnum,
                    'ext_source' => $extSource,
                    'ext_id' => $extId,
                ]);

                return $this->responseFor($protocol, 'success');
            } catch (QueryException $e) {
                // Αν το ext_id πρόλαβε να καταχωρηθεί από άλλο request, επέστρεψέ το.
                $existing = $this->findExisting($extSource, $extId);
                if ($existing) {
                    return $this->responseFor($existing, 'success');
                }

                if ($attempts >= 5 || !$this->isDuplicateKey($e)) {
                    throw $e;
                }

                usleep(100000);
            }
        }
    }

    /**
     * GET /api/entries/{etos}/{arithmos}
     */
    public function show($etos, $arithmos)
    {
        $protocol = Protocol::where('etos', (int) $etos)
            ->where('protocolnum', (int) $arithmos)
            ->first();

        if (!$protocol) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return $this->responseFor($protocol, 'active');
    }

    private function findExisting(string $source, string $externalId, bool $lock = false): ?Protocol
    {
        if ($source === '' || $externalId === '') {
            return null;
        }

        $query = ExternalProtocolRef::where('source', $source)
            ->where('external_id', $externalId);

        if ($lock) {
            $query->lockForUpdate();
        }

        $ref = $query->first();

        return $ref ? $ref->protocol : null;
    }

    private function activeYear(): int
    {
        $year = trim((string) Config::getConfigValueOf('yearInUse'));

        if (preg_match('/^\d{4}$/', $year)) {
            return (int) $year;
        }

        return (int) Carbon::now()->format('Y');
    }

    private function nextProtocolNumber(int $etos): int
    {
        $first = (int) Config::getConfigValueOf('firstProtocolNum');
        $yearInUse = trim((string) Config::getConfigValueOf('yearInUse'));

        if (Protocol::count() === 0) {
            return $first > 0 ? $first : 1;
        }

        if ($yearInUse !== '') {
            $max = (int) Protocol::where('etos', $etos)->max('protocolnum');
        } else {
            $max = (int) Protocol::max('protocolnum');
        }

        return $max > 0 ? $max + 1 : 1;
    }

    private function folderFor(string $extId, $requested): string
    {
        $requested = trim((string) $requested);

        if ($requested !== '') {
            return $requested;
        }

        if (strpos($extId, 'apallagi-') === 0) {
            return (string) config('services.praktiki.fakelos_apallagi', 'Φ.1.1.3');
        }

        return (string) config('services.praktiki.fakelos', 'Φ.1.1.1');
    }

    private function responseFor(Protocol $protocol, string $status)
    {
        $entryDate = '';

        if ($protocol->protocoldate) {
            try {
                $entryDate = Carbon::createFromFormat('Ymd', (string) $protocol->protocoldate)
                    ->format('Y-m-d');
            } catch (\Exception $e) {
                $entryDate = '';
            }
        }

        return response()->json([
            'status' => $status,
            'code' => $protocol->etos . '/' . $protocol->protocolnum,
            'year' => (int) $protocol->etos,
            'number' => (int) $protocol->protocolnum,
            'entry_date' => $entryDate,
            'subject' => $protocol->thema,
            'party' => $protocol->in_arxi_ekdosis ?: $protocol->out_to,
            'direction' => $protocol->out_date ? 'out' : 'in',
            'protocol_id' => $protocol->id,
        ]);
    }

    private function isDuplicateKey(QueryException $e): bool
    {
        if ((string) $e->getCode() === '23000') {
            return true;
        }

        return isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062;
    }
}
