<?php
namespace App\Exports;

use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class LeadsExport implements FromCollection, WithHeadings,ShouldAutoSize,WithMapping
{
    public function collection()
    {
        return Lead::all();
    }

    public function headings(): array
    {
        return [
            'Property ID',
            'Name',
            'Phone Number',
            'Email',
            'Message',
            'Contact Preference',
            'Type',
            'Scheduled Time',
            'Scheduled Date',
            'Status',
            'Comment',
            'User ID',
            'Agent Accepted',
            'Agent IP',
            'Accept Date Time',
            'Mobile Code',
            'Created At',
        ];
    }

    public function map($lead): array
    {
		$property = Property::find($lead->property_id);
		$user = User::find($lead->user_id);
        return [
			$property ? $property->title : 'N/A',
            $lead->name,
            $lead->phone_number,
            $lead->email,
            $lead->message,
            $lead->contact_preference,
            $lead->type,
            $lead->scheduled_time,
            $lead->scheduled_date,
            $lead->status,
            $lead->comment,
            $user ? $user->name : 'N/A',
            $lead->agent_accepted,
            $lead->agent_ip,
            $lead->accept_date_time,
            $lead->mobile_code,
            $lead->created_at ? $lead->created_at->format('Y-m-d H:i:s') : null,
        ];
    }
}


