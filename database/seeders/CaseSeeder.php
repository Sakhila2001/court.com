<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('case')->insert([
            [
                'name' => 'John Doe',
                'address' => '123 Elm Street',
                'case_number' => '12345',
                'filling_date' => '2023-01-15',
                'case_category_id' => 1,
                'case_sub_category_id' => 2,
                'plaintiff_name' => 'John Plaintiff',
                'defendant_name' => 'Jane Defendant',
                'courtroom_number' => '101',
                'hearing_date' => '2023-02-15',
                'case_summary' => 'This is a sample case summary.',
                'status' => 0, // Pending
                'case_documents' => null,
                'case_priority' => 'High',
                'witnesses' => 'Witness 1, Witness 2',
                'file_name' => 'case_file.pdf',
                'file_original_name' => null,
                'dismissed_date' => null,
                'dismissed_reason' => null,
                'concluded_date' => null,
                'concluded_decision' => null,
                'reopened_date' => null,
                'reopened_by' => null,
                'reopened_reason' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'address' => '456 Oak Avenue',
                'case_number' => 'CN67890',
                'filling_date' => '2023-03-01',
                'case_category_id' => 2,
                'case_sub_category_id' => 3,
                'plaintiff_name' => 'Smith Plaintiff',
                'defendant_name' => 'Doe Defendant',
                'courtroom_number' => '202B',
                'hearing_date' => '2023-04-01',
                'case_summary' => 'Another sample case summary.',
                'status' => 1, // Under Trial
                'case_documents' => null,
                'case_priority' => 'Medium',
                'witnesses' => 'Witness A, Witness B',
                'file_name' => null,
                'file_original_name' => null,
                'dismissed_date' => null,
                'dismissed_reason' => null,
                'concluded_date' => null,
                'concluded_decision' => null,
                'reopened_date' => null,
                'reopened_by' => null,
                'reopened_reason' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Case Doe',
                'address' => '123 Elm Street',
                'case_number' => '12345',
                'filling_date' => '2023-01-15',
                'case_category_id' => 1,
                'case_sub_category_id' => 2,
                'plaintiff_name' => 'John Plaintiff',
                'defendant_name' => 'Jane Defendant',
                'courtroom_number' => '101',
                'hearing_date' => '2023-02-15',
                'case_summary' => 'This is a sample case summary.',
                'status' => 0, // Pending
                'case_documents' => null,
                'case_priority' => 'High',
                'witnesses' => 'Witness 1, Witness 2',
                'file_name' => 'case_file.pdf',
                'file_original_name' => null,
                'dismissed_date' => null,
                'dismissed_reason' => null,
                'concluded_date' => null,
                'concluded_decision' => null,
                'reopened_date' => null,
                'reopened_by' => null,
                'reopened_reason' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sakhila Smith',
                'address' => '456 Oak Avenue',
                'case_number' => 'CN67890',
                'filling_date' => '2023-03-01',
                'case_category_id' => 2,
                'case_sub_category_id' => 3,
                'plaintiff_name' => 'Smith Plaintiff',
                'defendant_name' => 'Doe Defendant',
                'courtroom_number' => '202B',
                'hearing_date' => '2023-04-01',
                'case_summary' => 'Another sample case summary.',
                'status' => 1, // Under Trial
                'case_documents' => null,
                'case_priority' => 'Medium',
                'witnesses' => 'Witness A, Witness B',
                'file_name' => null,
                'file_original_name' => null,
                'dismissed_date' => null,
                'dismissed_reason' => null,
                'concluded_date' => null,
                'concluded_decision' => null,
                'reopened_date' => null,
                'reopened_by' => null,
                'reopened_reason' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
