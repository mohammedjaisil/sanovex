<x-mail::message>
# New website enquiry

**{{ $enquiry->typeLabel() }}**

<x-mail::table>
| | |
|:--|:--|
| Name | {{ $enquiry->name }} |
| Company | {{ $enquiry->company ?: '—' }} |
| Email | {{ $enquiry->email }} |
| Phone | {{ $enquiry->phone }} |
| Location | {{ $enquiry->location ?: '—' }} |
| Received | {{ $enquiry->created_at->timezone('Asia/Kolkata')->format('d M Y, g:i A') }} IST |
</x-mail::table>

{{ $enquiry->message }}

Reply to this email to respond to {{ $enquiry->name }} directly.
</x-mail::message>
