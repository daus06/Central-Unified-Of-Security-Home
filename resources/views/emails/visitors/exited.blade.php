<x-mail::message>
# Visitor Departed

Hello **{{ $visitor->host->name }}**,

Your visitor, **{{ $visitor->name }}**, has just scanned their Exit QR code and is now leaving the premises.

**Exit Time:** {{ now()->format('d M Y, h:i A') }}  

---

Thanks,<br>
Central Security Team

Thanks,<br>
Central Security Team
</x-mail::message>
