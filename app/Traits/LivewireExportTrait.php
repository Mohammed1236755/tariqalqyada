<?php

namespace App\Traits;

use App\Exports\ClientExport;
use App\Jobs\ExportJob;
use App\Jobs\NotifyUserOfCompletedExport;
use App\Models\Downloadable;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

trait LivewireExportTrait
{
    public $downloadables;

    /**
     * Initialize the LivewireExportTrait.
     *
     * @throws Exception
     */
    public function mountLivewireExportTrait()
    {
        $this->loadDownloadables();

        if (!$this->classModel) {
            throw new Exception('The classModel property is required.');
        }
    }

    /**
     * Load downloadable files associated with the user.
     */
    public function loadDownloadables()
    {
        $this->downloadables = user()->downloadables->all();
    }

    /**
     * Export data to a CSV file and handle both batch and direct export cases.
     */
    public function exportCsv()
    {
        $this->selectAll = false;


        $models = $this->models;

        // Handle batch export if no models are selected
        // if (!count($models)) {
        return $this->handleBatchExport();
        // }

        // Handle direct export of selected models
        // $this->models = [];
        // return Excel::download(
        //     app($this->exportClass, ['batchStart' => 0, 'batchSize' => count($models),'models' => $models]),
        //     $this->pluralClassName .'(' . count($models) . ').xlsx'
        // )->deleteFileAfterSend();
    }

    /**
     * Handle batch export of data.
     *
     * @return mixed
     */
    private function handleBatchExport()
    {
        $masterFileName = $this->pluralClassName . '_master_' . Str::random(5) . '.xlsx';
        $masterFilePath = $this->createMasterExcelFile($masterFileName);

        if (!$masterFilePath) {
            $this->dispatch('fail', message: __('An error occurred. Please try again.'));
            return;
        }

        $downloadable = user()->downloadables()->create();
        $this->dispatchBatchExportJobs($masterFilePath, $downloadable);

        // return $this->dispatch('openModal',title:'تمت العملية بنجاح', message: 'سيتم ارسال الملف الى البريد الالكتروني' . user()->email);

        return $this->dispatch('openModal', title: 'تمت العملية بنجاح', message: 'سيتم ارسال الملف الى البريد الالكتروني <span style="color: #0d6efd;">(' . user()->email . ')</span> خلال دقائق.');


        // $this->dispatch('export_on_process');
        // return $this->dispatch('success', message: __('The process is running in the background'));
    }


    /**
     * Dispatch jobs to export data in chunks.
     *
     * @param string $masterFilePath
     * @param Downloadable $downloadable
     */
    private function dispatchBatchExportJobs(string $masterFilePath, Downloadable $downloadable)
    {

        $models = $this->models;
        if (!count($models)) {
            $totalRows = $this->getQueryWithFilters()->count();
        } else {
            $totalRows = count($models);
        }

        $chunkSize = 2000;
        $totalChunks = min(ceil($totalRows / $chunkSize), 100);

        Log::channel('daily')->info("Starting export of {$totalRows} {$this->pluralClassName}...");

        for ($i = 1; $i <= $totalChunks; $i++) {
            $batchStart = ($i - 1) * $chunkSize;
            ExportJob::dispatch(
                $this->exportClass,
                $batchStart,
                $chunkSize,
                $masterFilePath,
                $downloadable,
                $this->exportFilters ? $this->only($this->exportFilters) : [],
                $i * (100 / $totalChunks),
                $models,
            )->onQueue('default');

            Log::channel('daily')->info("Dispatched job for batch {$i}: start={$batchStart}, size={$chunkSize}");
        }
        NotifyUserOfCompletedExport::dispatch(__($this->pluralizedClassName), user(), $masterFilePath, $downloadable)->onQueue('default');
        Log::channel('daily')->info('All jobs dispatched and merge job queued!');
    }

    /**
     * Create the master Excel file.
     *
     * @param string $outputFileName
     * @return string|null
     */
    private function createMasterExcelFile(string $outputFileName): ?string
    {
        try {
            $storagePath = 'public/exports';
            if (!Storage::exists($storagePath)) {
                Storage::makeDirectory($storagePath);
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $sheet->fromArray($this->getExportHeader(), null, 'A1');

            $outputPath = "{$storagePath}/{$outputFileName}";
            $writer = new Xlsx($spreadsheet);
            $writer->save(Storage::path($outputPath));

            return "exports/{$outputFileName}";
        } catch (\Exception $e) {
            Log::error('Failed to create master Excel file: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get export header row from the export class.
     *
     * @return array
     */
    private function getExportHeader(): array
    {
        return (new $this->exportClass(0, 0))->headings();
    }

    /**
     * Trigger file download for the given downloadable item.
     *
     * @param Downloadable $downloadable
     */
    public function downloadFile(Downloadable $downloadable)
    {
        $this->dispatch('download-file', url: $downloadable->file());
    }
}
