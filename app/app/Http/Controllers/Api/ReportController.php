<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\XmlExportService;

class ReportController extends Controller
{
    protected $xmlService;

    public function __construct(XmlExportService $xmlService)
    {
        $this->xmlService = $xmlService;
    }

    public function export()
    {
        $xml = $this->xmlService->exportBorrowRecords();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }
}