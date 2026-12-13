<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\SentEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SentEmailsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected array $params;

    public function __construct(array $params = [])
    {
        $this->params = $params;
    }

    public function query(): Builder
    {
        $query = SentEmail::query()->orderBy('id', 'desc');

        if (! empty($this->params['to'])) {
            $query->where('to', 'like', '%' . $this->params['to'] . '%');
        }

        if (! empty($this->params['created_at'])) {
            $parts = explode(' to ', (string) $this->params['created_at']);
            if (isset($parts[1])) {
                $from = Carbon::parse($parts[0])->startOfDay();
                $to   = Carbon::parse($parts[1])->endOfDay();
                $query->whereBetween('created_at', [$from, $to]);
            }
        }

        return $query;
    }

    public function headings(): array
    {
        return ['ID', 'Date', 'From', 'To', 'CC', 'BCC', 'Subject'];
    }

    public function map($email): array
    {
        return [
            $email->id,
            $email->date,
            $email->from,
            $email->to,
            $email->cc,
            $email->bcc,
            $email->subject,
        ];
    }
}
