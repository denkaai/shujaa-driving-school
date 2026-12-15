New enquiry received on {{ config('school.name') }}

Full name: {{ $enquiry->full_name }}
Phone: {{ $enquiry->phone }}
Email: {{ $enquiry->email ?: 'Not provided' }}
Class / Service: {{ $enquiry->course_class }}
Preferred start date: {{ $enquiry->preferred_start ? $enquiry->preferred_start->format('Y-m-d') : 'Not specified' }}
Message:
{{ $enquiry->message ?: 'None' }}

Submitted at: {{ $enquiry->created_at?->toDateTimeString() }}
