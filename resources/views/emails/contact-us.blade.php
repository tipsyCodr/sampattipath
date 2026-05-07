<x-mail::message>
# New Contact Inquiry

You have received a new contact inquiry from your website.

**Name:** {{ $data['name'] }}
**Phone:** {{ $data['phone'] }}
**Email:** {{ $data['email'] ?? 'Not provided' }}
**Subject:** {{ $data['subject'] ?? 'No subject' }}

**Message:**
{{ $data['message'] }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
