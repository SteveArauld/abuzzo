<x-mail.layout :title="($forAdmin ? 'Neue Bestellung' : 'Bestellbestätigung').' '.$order->number">
    <h1 style="margin:0 0 12px;font-size:22px;line-height:28px;color:#1D503D;">
        {{ $forAdmin ? 'Neue Bestellung' : 'Vielen Dank für Ihre Bestellung' }}
    </h1>
    <p style="margin:0 0 20px;">
        {{ $forAdmin ? 'Eine Bestellung ist eingegangen.' : 'Wir haben Ihre Bestellung aufgenommen.' }}
        Bestellnummer <strong style="color:#B10000;">{{ $order->number }}</strong>.
    </p>

    <p style="margin:0 0 6px;font-size:13px;letter-spacing:0.04em;text-transform:uppercase;color:#1D503D;font-weight:700;">Bestelladresse</p>
    <p style="margin:0 0 20px;">
        {{ $order->name }}<br>
        <a href="mailto:{{ $order->email }}" style="color:#B10000;text-decoration:none;">{{ $order->email }}</a><br>
        @if ($order->phone){{ $order->phone }}<br>@endif
        @if ($order->company){{ $order->company }}<br>@endif
        {{ $order->street }}<br>
        {{ $order->postal_code }} {{ $order->city }}<br>
        {{ $order->country }}
    </p>

    <p style="margin:0 0 6px;font-size:13px;letter-spacing:0.04em;text-transform:uppercase;color:#1D503D;font-weight:700;">Lieferung</p>
    @if ($order->deliver_to_billing)
        <p style="margin:0 0 20px;">Lieferung an die Bestelladresse.</p>
    @else
        <p style="margin:0 0 20px;">
            {{ $order->delivery_name }}<br>
            @if ($order->delivery_phone){{ $order->delivery_phone }}<br>@endif
            {{ $order->delivery_street }}<br>
            {{ $order->delivery_postal_code }} {{ $order->delivery_city }}<br>
            {{ $order->delivery_country }}
        </p>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:0 0 16px;">
        @foreach ($order->items as $item)
            <tr>
                <td style="padding:12px 0;border-top:1px solid #e4e7e4;font-size:14px;line-height:20px;">
                    <strong>{{ $item->quantity }} × {{ $item->name }}</strong>
                    @if ($item->sku)
                        <br><span style="color:#5c665c;">{{ $item->sku }}</span>
                    @endif
                </td>
                <td style="padding:12px 0;border-top:1px solid #e4e7e4;font-size:14px;line-height:20px;text-align:right;white-space:nowrap;color:#B10000;font-weight:700;">
                    {{ $item->formattedLinePrice() ?? 'Preis auf Anfrage' }}
                </td>
            </tr>
        @endforeach
        <tr>
            <td style="padding:14px 0 0;border-top:2px solid #1D503D;font-weight:700;">Summe</td>
            <td style="padding:14px 0 0;border-top:2px solid #1D503D;text-align:right;font-weight:700;color:#B10000;">
                {{ $order->formattedTotal() ?? 'Preis auf Anfrage' }}
            </td>
        </tr>
    </table>

    @if ($order->message)
        <p style="margin:8px 0 0;padding:14px 16px;background:#f3f4f2;border-radius:8px;">
            <strong style="color:#1D503D;">Nachricht</strong><br>
            {{ $order->message }}
        </p>
    @endif
</x-mail.layout>
