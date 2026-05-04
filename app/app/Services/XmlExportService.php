<?php

namespace App\Services;

use App\Models\BorrowRecord;

class XmlExportService
{
    public function exportBorrowRecords()
    {
        $records = BorrowRecord::all();

        $xml = new \SimpleXMLElement('<borrow_records/>');

        foreach ($records as $r) {
            $item = $xml->addChild('record');

            $item->addChild('book_id', $r->book_id);
            $item->addChild('borrower', $r->borrower_name);
            $item->addChild('borrow_date', $r->borrow_date);
            $item->addChild('due_date', $r->due_date);
            $item->addChild('return_date', $r->return_date ?? '');
        }

        return response($xml)
        ->header('Content-Type', 'application/xml')
        ->header('Content-Disposition', 'attachment; filename="report.xml"');
    }
}