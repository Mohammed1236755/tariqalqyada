<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Storage;

class MergeExcelFilesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600; // زمن التنفيذ الأقصى

    public function __construct(protected $user, public $filePaths, public $outputFileName) {}

    public function handle()
    {

        ini_set('memory_limit', -1); // زيادة الحد إلى 2 جيجابايت


        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $currentRow = 1; // تتبع الصف الحالي
        $isFirstFile = true; // للتحقق من الملف الأول فقط

        foreach ($this->filePaths as $filePath) {
            if (!Storage::exists('public/' . $filePath)) {
                Log::channel('daily')->error("File does not exist: {$filePath}");
                continue;
            }

            Log::channel('daily')->info("Processing file: {$filePath}");
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true); // تحميل البيانات فقط بدون التنسيق
            $spreadsheetToMerge = $reader->load(Storage::path('public/' . $filePath));
            $sheetToMerge = $spreadsheetToMerge->getActiveSheet();
            $highestRow = $sheetToMerge->getHighestRow();
            $highestColumn = $sheetToMerge->getHighestColumn();
            $startRow = $isFirstFile ? 1 : 2;

            // قراءة الصفوف على دفعات
            for ($row = $startRow; $row <= $highestRow; $row += 100) {
                $endRow = min($row + 99, $highestRow);
                $rowData = $sheetToMerge->rangeToArray("A{$row}:{$highestColumn}{$endRow}", null, true, true, true);

                foreach ($rowData as $dataRow) {
                    $sheet->fromArray($dataRow, null, "A{$currentRow}");
                    $currentRow++;
                }
                Log::channel('daily')->info("Processing data for file: {$filePath}");

            }
            sleep(1);

            $isFirstFile = false; // بعد معالجة أول ملف
        }

        $outputPath = Storage::path('public/exports/' . $this->outputFileName);
        $writer = new Xlsx($spreadsheet);
        $writer->save($outputPath);

        Log::channel('daily')->info("Merged file created at: {$outputPath}");

        // // new NotifyUserOfCompletedExport($this->user, $this->outputFileName);
        // NotifyUserOfCompletedExport::dispatch($this->user ,$this->outputFileName)->onQueue('default');

        // // حذف الملفات المؤقتة إذا لزم الأمر
        // foreach ($this->filePaths as $filePath) {
        //     Storage::delete('public/'.$filePath);
        // }



    }
}
