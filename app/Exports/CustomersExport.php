<?php
namespace App\Exports;
use App\Models\Role;
use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomersExport implements FromCollection, WithHeadings,ShouldAutoSize,WithMapping
{
       public function collection()
    {
        return Customer::get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Role Name',
            'National ID',
            'Phone Number',
            'Area Of Residency',
          
            'Preferred Contact',
            'Created At',
        ];
    }

    public function map($customer): array
    {
        $role = Role::find($customer->role_id);

        return [
            $customer->full_name,
            $customer->email_address,
            $role ? $role->name : 'N/A',
            $customer->national_id,
            $customer->phone_number,
            $customer->area_of_residency,
            $customer->preferred_contact,
            $customer->created_at ? $customer->created_at->format('Y-m-d H:i:s') : null,
        ];
    }
}


