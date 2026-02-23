<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExportTemplate implements FromCollection, WithEvents, WithHeadings
{
    public function collection()
    {
        return new Collection([
            ['', '', '', '', '', ''],
        ]);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Mobile No',
            'Roles',
            'Department',
            'Status',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $spreadsheet = $event->sheet->getDelegate()->getParent();

                // Create hidden sheet for dropdown values
                $dropdownSheet = $spreadsheet->createSheet();
                $dropdownSheet->setTitle('Dropdowns');

                $roles = [
                    'Proposer',
                    'L-1 Approver (CFO & Team)',
                    'L-2 Approver (CS & Team)',
                    'Management',
                ];

                foreach ($roles as $index => $role) {
                    $dropdownSheet->setCellValue('A' . ($index + 1), $role);
                }

                $spreadsheet->setActiveSheetIndex(0);

                // Apply dropdown to Roles column (D)
                for ($row = 2; $row <= 100; $row++) {
                    $validation = $event->sheet
                        ->getDelegate()
                        ->getCell("D{$row}")
                        ->getDataValidation();

                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setAllowBlank(true);
                    $validation->setShowDropDown(true);
                    $validation->setFormula1('=Dropdowns!$A$1:$A$4');
                }

                // Hide dropdown sheet
                $dropdownSheet->setSheetState(Worksheet::SHEETSTATE_HIDDEN);
            },
        ];
    }
}
