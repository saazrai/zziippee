@component('mail::message')
# Enrollment Confirmation

Hello {{ $user->name }},

You have been successfully enrolled in {{ $course->name }}.

**Enrollment Details:**
- Enrollment ID: {{ $enrollment->id }}
- Enrolled at: {{ $enrollment->purchased_at?->format('M d, Y H:i') }}
@if($enrollment->expires_at)
- Expires at: {{ $enrollment->expires_at->format('M d, Y H:i') }}
@else
- Access is permanent
@endif

Thank you for your enrollment!

@endcomponent
