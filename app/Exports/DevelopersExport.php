<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class DevelopersExport implements FromCollection, WithHeadings,ShouldAutoSize,WithMapping
{
    public function collection()
    {
        return User::where('type', 'developer')->get();
    }

    public function headings(): array
    {
        return [
            
            'Name',
            'Email',
            'Agency/Company',
            'National ID',
            'Company Registration No.',
            'Phone Number',
            'Office Address',
            'Website',
            'Properties To List',
            'Ongoing Projects',
            'Zip Code',
            'City',
            'Country',
            'Created At',
        ];
    }

    public function map($user): array
    {
        return [
            
            $user->name,
            $user->email,
            $user->agency_company,
            $user->national_id,
            $user->company_reg_no,
            $user->phone_number,
            $user->office_address,
            $user->website,
            $user->properties_to_list,
            $user->ongoing_projects,
            $user->zip_code,
            $user->city,
            $user->country,
            $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : null,
        ];
    }
}


