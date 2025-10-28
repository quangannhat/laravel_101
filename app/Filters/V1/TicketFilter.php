<?php

namespace App\Filters\V1;

use App\Traits\ApplyFilters;
use Illuminate\Http\Request;

class TicketFilter
{
    use ApplyFilters;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function status(string $value)
    {
        return $this->builder->where('status', $value);
    }
}
