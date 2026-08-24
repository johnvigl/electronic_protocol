<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class KeepvaluesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζομένοι', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Πρακτική άσκηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.1.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Έναρξη Πρακτικής Άσκησης', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.1.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Περάτωση Πρακτικής Άσκησης', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.1.3', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Απαλλαγή από Πρακτική Άσκηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Φοίτηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.2.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Ατομικά Δελτία', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.2.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Βεβαιώσεις Φοίτησης', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.2.3', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Βεβαιώσεις Αποφοίτησης', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.2.4', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Βεβαιώσεις Στρατολογίας', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.3', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Εγγραφές', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.4', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Μετεγγραφές για Φοίτηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.5', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Μετεγγραφές για Πρακτική Άσκηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.6', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Διαγραφές', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.1.7', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Καταρτιζόμενοι - Δικαιολόγηση απουσιών', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Εκπαιδευτές', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.2.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Εκπαιδευτές - Βεβαιώσεις', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.2.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Εκπαιδευτές - Αξιολόγηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.3', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΓΓΕΕΚΔΒΜ', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ - Παγία Προκαταβολή', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ - Καταρτιζόμενοι', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4.2.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ - Καταρτιζόμενοι - Πρακτική Άσκηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4.3', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ - Εκπαιδευτές', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4.3.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ - Εκπαιδευτές - Συμβάσεις', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4.3.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ - Εκπαιδευτές - ΤΠΥ', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.4.4', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'ΙΝΕΔΙΒΙΜ - Πάγιος Εξοπλισμός', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.5', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Διοίκηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.5.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Διοίκηση - Άδειες', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.5.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Διοίκηση - Αξιολόγηση', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.5.3', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Διοίκηση - Απεργίες', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.6', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Άλλα Υπηρεσιακά', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.7', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Δήμος - Περιφέρεια', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.7.1', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Περιφέρεια Κρήτης', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.7.2', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Δήμος Ρεθύμνης', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);
      DB::table('keepvalues')->insertOrIgnore(['fakelos' => 'Φ.10', 'keep' => NULL, 'keep_alt' => NULL, 'describe' => 'Νομοθεσία', 'remarks' => NULL, 'created_at' => Carbon::now()->format('Y-m-d H:i:s'), 'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),]);

    }
}
