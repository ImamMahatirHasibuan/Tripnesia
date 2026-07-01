<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Booking::with(['user', 'trip', 'departure', 'payment']);

        if (!empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }
        if (!empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Kode Booking', 'Nama Customer', 'Email', 'No. HP',
            'Trip', 'Destinasi', 'Tgl Berangkat', 'Tgl Kembali',
            'Jumlah Peserta', 'Harga/Orang', 'Total Harga', 'Status', 'Tgl Booking'
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $row->booking_code,
            $row->user->name,
            $row->user->email,
            $row->contact_phone,
            $row->trip->title,
            $row->trip->destination,
            $row->departure->departure_date->format('d/m/Y'),
            $row->departure->return_date->format('d/m/Y'),
            $row->total_participants,
            $row->price_per_person,
            $row->total_price,
            ucfirst($row->status),
            $row->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'F59E0B']]],
        ];
    }
}
