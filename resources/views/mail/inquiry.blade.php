<x-mail.layout :title="'Anfrage '.$inquiry->id">
    <h1 style="margin:0 0 12px;font-size:22px;line-height:28px;color:#1D503D;">Neue Anfrage</h1>
    <p style="margin:0 0 20px;">Eine Anfrage ist über die Website eingegangen.</p>

    <p style="margin:0 0 20px;">
        <strong>{{ $inquiry->name }}</strong><br>
        <a href="mailto:{{ $inquiry->email }}" style="color:#B10000;text-decoration:none;">{{ $inquiry->email }}</a><br>
        @if ($inquiry->phone){{ $inquiry->phone }}<br>@endif
        @if ($inquiry->company){{ $inquiry->company }}<br>@endif
        Typ: {{ $inquiry->type }}
        @if ($inquiry->quantity)<br>Menge: {{ $inquiry->quantity }}@endif
        @if ($inquiry->product)<br>Maschine: {{ $inquiry->product->name }}@endif
    </p>

    <p style="margin:0;padding:14px 16px;background:#f3f4f2;border-radius:8px;">
        {{ $inquiry->message }}
    </p>
</x-mail.layout>
