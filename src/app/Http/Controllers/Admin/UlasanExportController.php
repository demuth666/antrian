<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UlasanExcelExporter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UlasanExportController extends Controller
{
    public function __invoke(UlasanExcelExporter $exporter): StreamedResponse
    {
        $namaBerkas = 'hasil-survei-kepuasan-'.now()->format('Y-m-d-His').'.xlsx';

        return response()->streamDownload(
            function () use ($exporter): void {
                echo $exporter->konten();
            },
            $namaBerkas,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'no-store, private',
            ],
        );
    }
}
