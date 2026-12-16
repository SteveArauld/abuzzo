<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>{{ $forAdmin ? 'Neue Bestellung' : 'Bestellbestätigung' }} {{ $order->number }}</title>
</head>
<body>
    <p>{{ $forAdmin ? 'Eine neue Bestellung ist eingegangen.' : 'Vielen Dank für Ihre Bestellung.' }}</p>
    <p>Bestellnummer: {{ $order->number }}</p>
    <p>
        {{ $order->name }}<br>
        {{ $order->email }}<br>
        @if ($order->phone){{ $order->phone }}<br>@endif
        @if ($order->company){{ $order->company }}<br>@endif
        {{ $order->street }}<br>
        {{ $order->postal_code }} {{ $order->city }}<br>
        {{ $order->country }}
    </p>
    @if ($order->deliver_to_billing)
        <p>Lieferung an die Bestelladresse.</p>
    @else
        <p>
            Lieferadresse:<br>
            {{ $order->delivery_name }}<br>
            @if ($order->delivery_phone){{ $order->delivery_phone }}<br>@endif
            {{ $order->delivery_street }}<br>
            {{ $order->delivery_postal_code }} {{ $order->delivery_city }}<br>
            {{ $order->delivery_country }}
        </p>
    @endif
    <ul>
        @foreach ($order->items as $item)
            <li>
                {{ $item->quantity }} × {{ $item->name }}
                @if ($item->sku) ({{ $item->sku }}) @endif
                — {{ $item->formattedLinePrice() ?? 'Preis auf Anfrage' }}
            </li>
        @endforeach
    </ul>
    <p>Summe: {{ $order->formattedTotal() ?? 'Preis auf Anfrage' }}</p>
    @if ($order->message)
        <p>Nachricht: {{ $order->message }}</p>
    @endif
</body>
</html>
