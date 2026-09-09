@component('mail::message')
# New enquiry received

**Name:** {{ $enquiry->name }}
**Email:** {{ $enquiry->email ?: 'Not provided' }}
**Mobile:** {{ $enquiry->mobile }}
**Subject:** {{ $enquiry->subject ?: 'General enquiry' }}
**Source:** {{ $enquiry->subject === 'Campaign Lead' ? 'Campaign page' : 'Contact page' }}

**Message**

{{ $enquiry->message }}

Thanks,
{{ config('app.name') }}
@endcomponent
