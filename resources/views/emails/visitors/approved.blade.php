<x-mail::message>
# Visitor Approved

Hello **{{ $visitor->host->name }}**,

Your visitor registration request has been **approved** by Security.

Here are the details of the approved visitor:

**Visitor Name:** {{ $visitor->name }}  
**IC Number:** {{ $visitor->ic_number }}  
**Phone:** {{ $visitor->phone }}  
@if($visitor->vehicle_plate)
**Vehicle Plate:** {{ strtoupper($visitor->vehicle_plate) }}  
@endif
@if($visitor->scheduled_at)
**Scheduled For:** {{ $visitor->scheduled_at->format('d M Y, h:i A') }}  
@endif

---

### Access Passes Ready
Temporary access QR codes (Entry & Exit) have been generated. Please view the passes on your dashboard and share them with your guest.

<x-mail::button :url="route('visitor.pass', $visitor->token)" color="success">
View QR Passes
</x-mail::button>

Thanks,<br>
Central Security Team
</x-mail::message>
