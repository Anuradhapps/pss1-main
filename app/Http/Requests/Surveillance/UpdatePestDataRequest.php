<?php

declare(strict_types=1);

namespace App\Http\Requests\Surveillance;

class UpdatePestDataRequest extends StorePestDataRequest
{
    // Inherits validation rules and authorization from StorePestDataRequest;
    // record-level ownership/admin authorization is enforced via CommonDataCollectPolicy.
}
