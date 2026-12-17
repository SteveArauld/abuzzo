<p class="text-body-s cl-text-7 mb-16">{{ __('ui.pages.widerruf') }}</p>

<h5 class="mb-12">Widerrufsrecht für Verbraucher</h5>
<p class="text-body-s cl-text-7 mb-16">Wenn Sie als Verbraucher einen Fernabsatzvertrag schließen, können Sie diesen Vertrag innerhalb von 14 Tagen ohne Angabe von Gründen widerrufen. Die Frist beginnt an dem Tag, an dem Sie oder ein von Ihnen benannter Dritter die Ware erhalten haben.</p>
<p class="text-body-s cl-text-7 mb-16">Um den Widerruf auszuüben, informieren Sie {{ config('shop.company.legal_name') }} mit einer eindeutigen Erklärung, zum Beispiel per E-Mail. Zur Fristwahrung genügt es, die Erklärung vor Ablauf der Frist abzusenden.</p>

<h5 class="mb-12">Folgen des Widerrufs</h5>
<p class="text-body-s cl-text-7 mb-16">Nach einem wirksamen Widerruf erstatten wir alle Zahlungen, die wir von Ihnen erhalten haben, unverzüglich und spätestens binnen 14 Tagen ab dem Tag, an dem die Widerrufserklärung bei uns eingegangen ist. Für die Rückzahlung verwenden wir dasselbe Zahlungsmittel, das Sie eingesetzt haben, sofern nichts anderes vereinbart wurde.</p>
<p class="text-body-s cl-text-7 mb-16">Sie senden die Ware unverzüglich und spätestens binnen 14 Tagen ab dem Tag zurück, an dem Sie uns über den Widerruf informiert haben. Die Frist ist gewahrt, wenn Sie die Ware vor Ablauf der 14 Tage absenden.</p>

<h5 class="mb-12">Gewerbliche Bestellungen</h5>
<p class="text-body-s cl-text-7 mb-16">Bestellungen von Unternehmen für deren gewerbliche Tätigkeit sind keine Verbraucherverträge. Das gesetzliche Widerrufsrecht gilt für diese Bestellungen nicht.</p>

<h5 class="mb-12">Widerruf erklären</h5>
<p class="text-body-s cl-text-7 mb-24">
    @if (filled(config('shop.company.email')))
        Widerruf an {{ config('shop.company.legal_name') }}, E-Mail <a href="mailto:{{ config('shop.company.email') }}" class="link-underline">{{ config('shop.company.email') }}</a>.
    @else
        Die E-Mail-Adresse für den Widerruf ist noch nicht hinterlegt. Sie steht in den fehlenden Angaben unter dieser Seite.
    @endif
    Die postalische Anschrift wird ergänzt, sobald Straße, Postleitzahl und Ort geprüft hinterlegt sind.
</p>
