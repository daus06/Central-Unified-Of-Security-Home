<x-mail::message>
# Visitor Arrived

Hello **{{ $visitor->host->name }}**,

Your visitor, **{{ $visitor->name }}**, has just scanned their Entry QR code and is now entering the premises.

**Entry Time:** {{ now()->format('d M Y, h:i A') }}  
**Vehicle Plate:** {{ $visitor->vehicle_plate ?: 'N/A' }}

---

Thanks,<br>
Central Security Team

Thanks,<br>
Central Security Team
</x-mail::message>
