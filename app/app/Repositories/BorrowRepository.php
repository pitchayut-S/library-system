<?php

namespace App\Repositories;

use App\Models\BorrowRecord;

class BorrowRepository 
{
    public function create($data)
    {
        return BorrowRecord::create($data);
    }

    public function find($id)
    {
        return BorrowRecord::findOrFail($id);
    }

    public function update($id, $data)
    {
        $record = $this->find($id);
        $record->update($data);
        return $record;
    }
}