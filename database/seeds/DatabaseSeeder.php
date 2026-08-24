<?php

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('roles')->insertOrIgnore([
            'role' => 'Διαχειριστής',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('roles')->insertOrIgnore([
            'role' => 'Αναθέτων',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('roles')->insertOrIgnore([
            'role' => 'Συγγραφέας',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('roles')->insertOrIgnore([
            'role' => 'Αναγνώστης',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'showRowsInPage',
            'value' => 25,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'allowUserChangeKeepSelect',
            'value' => 1,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'yearInUse',
            'value' => Carbon::now()->format('Y'),
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'protocolArrowStep',
            'value' => 10,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'protocolValidate',
            'value' => 1,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'safeNewProtocolNum',
            'value' => 1,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'updatesAutoCheck',
            'value' => 1,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'needsUpdate',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'minutesRefreshInterval',
            'value' => 5,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'ipiresiasName',
            'value' => 'Όνομα Σχολείου',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'searchField1',
            'value' => 'thema',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'searchField2',
            'value' => 'in_arxi_ekdosis',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'searchField3',
            'value' => 'ada',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'maxRowsInFindPage',
            'value' => 30,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'firstProtocolNum',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'diavgeiaUrl',
            'value' => 'http://static.diavgeia.gov.gr/doc/',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        if ('\\' === DIRECTORY_SEPARATOR) {
            DB::table('configs')->insertOrIgnore([
                'key' => 'mysqldumpPath',
                'value' => 'c:\xampp\mysql\bin\mysqldump.exe',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
        } else {
            DB::table('configs')->insertOrIgnore([
                'key' => 'mysqldumpPath',
                'value' => '/usr/bin/mysqldump',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
        }

        DB::table('configs')->insertOrIgnore([
            'key' => 'wideListProtocol',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'titleColor',
            'value' => Null,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'allowWriterUpdateProtocol',
            'value' => 1,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'allowWriterUpdateProtocolTimeInMinutes',
            'value' => 10,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'showUserInfo',
            'value' => 2,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'allowEmptyProtocol',
            'value' => null,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'saveCycleSxetiko',
            'value' => null,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'maxRowsInXlsExport',
            'value' => 5000,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'defaultImapEmail',
            'value' => 'default',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'daysToCheckEmailBack',
            'value' => 7,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'emailNumFetch',
            'value' => 5,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'emailFetchOrderDesc',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'allowListValuesMatchingInput',
            'value' => 1,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'sendEmailOnDiekperaiosiChange',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'alwaysShowFakelosInViewEmails',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'allowedEmailUsers',
            'value' => null,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'timeZone',
            'value' => 'Europe/Athens',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'limitProtocolAccessList',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'alwaysSendReceitForEmails',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);


        DB::table('configs')->insertOrIgnore([
            'key' => 'saveEmailAs',
            'value' => 'eml',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        DB::table('configs')->insertOrIgnore([
            'key' => 'putStamp',
            'value' => 0,
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        $this->call(KeepvaluesTableSeeder::class);

    }
}
