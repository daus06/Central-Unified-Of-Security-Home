<x-mail::message>
# Visitor Request Denied

Hello **{{ $visitor->host->name }}**,

Your visitor registration request has been **denied** by Security.

**Visitor Details:**
- **Name:** {{ $visitor->name }}
- **IC Number:** {{ $visitor->ic_number }}
- **Reason:** For security reasons, this visitor request cannot be approved at this time.

If you believe this is an error, please contact the Management Office.

Thanks,<br>
Central Security Team
</x-mail::message>
