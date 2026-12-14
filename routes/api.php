<?php

use App\Http\Controllers\PraktikiProtocolController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// --- NEW ROUTE FOR WORDPRESS INTEGRATION ---
Route::post('/generate-protocol', function (\Illuminate\Http\Request $request) {
    // 1. Έλεγχος του custom token
    $token = $request->header('X-API-Token');
    if ($token !== env('WP_API_TOKEN')) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // 2. Λήψη δεδομένων από το WordPress
    $name = $request->input('name');
    $surname = $request->input('surname');
    $email = $request->input('email');
    $readable_cert = $request->input('cert_type');
    $fullName = $surname . ' ' . $name;

    $etos = date('Y');
    $dbDateInt = date('Ymd');

    // 3. Υπολογισμός του επόμενου Αριθμού Πρωτοκόλλου
    $maxProtocolNum = \App\Protocol::where('etos', $etos)->max('protocolnum');
    $next_protocol_num = $maxProtocolNum ? $maxProtocolNum + 1 : 1;

    // 4. Αποθήκευση στη βάση δεδομένων
    try {
        $newProtocol = \App\Protocol::create([
            'user_id'          => 6, // Είναι ο χρήστης Wordpress
            'protocolnum'      => $next_protocol_num,
            'etos'             => $etos,

            // Στέλνουμε τον αριθμό αντί για κείμενο!
            'protocoldate'     => $dbDateInt,
            'in_date'          => $dbDateInt,
            'out_date'         => $dbDateInt,

            'thema'            => $readable_cert,
            'in_topos_ekdosis' => $request->input('in_topos_ekdosis', env('SCHOOL_URL', 'https://www.example.gr')),
            'in_arxi_ekdosis'  => $fullName,
	    // ΤΩΡΑ: Διαβάζουμε αυτά που στέλενει το WordPress
            // Αν για κάποιο λόγο λείπουν, βάζουμε ένα fallback κείμενο
            'in_perilipsi'     => $request->input('in_perilipsi', 'Αίτηση: ' . $readable_cert . ' ' . $fullName),
            'out_to'           => $fullName,
            'out_perilipsi'    => $request->input('out_perilipsi', $readable_cert . ' ' . $fullName),
        ]);

        // 5. Επιστροφή της απάντησης στο WordPress
        return response()->json([
            'status' => 'success',
            'protocol_number' => $newProtocol->protocolnum, // Στέλνει π.χ. το 962
            'protocol_date'   => date('d/m/Y')              // Στέλνει π.χ. 26/04/2026
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }});

// --- API για το praktiki (Πρακτική Άσκηση) ---
// Το κλειδί στέλνεται με header X-API-Key και ορίζεται στο .env
// ως PRAKTIKI_API_KEY.
Route::middleware('praktiki.key')->group(function () {
    Route::post('/protokollo', [PraktikiProtocolController::class, 'store']);

    Route::get('/entries/{etos}/{arithmos}', [PraktikiProtocolController::class, 'show'])
        ->where(['etos' => '[0-9]{4}', 'arithmos' => '[0-9]+']);
});
