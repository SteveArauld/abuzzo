<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryController extends Controller
{
    public function create(): View
    {
        return view('shop.contact', [
            'type' => 'contact',
            'product' => null,
        ]);
    }

    public function quote(Request $request): View
    {
        $product = null;

        if ($request->filled('product')) {
            $product = Product::query()->published()->find($request->integer('product'));
        }

        $wantsOrder = $request->string('intent')->toString() === 'order' && $product?->canBePurchasedOnline();

        return view('shop.contact', [
            'type' => $wantsOrder ? 'order' : 'quote',
            'product' => $product,
        ]);
    }

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return back()->with('status', __('ui.form.sent'));
        }

        $inquiry = Inquiry::query()->create([
            ...$request->safe()->except('website'),
            'locale' => app()->getLocale(),
        ]);

        $recipient = config('shop.company.email');
        $mailed = false;

        if (is_string($recipient) && $recipient !== '') {
            try {
                Mail::raw($this->mailBody($inquiry), function ($message) use ($recipient, $inquiry): void {
                    $message->to($recipient)->replyTo($inquiry->email)->subject('Anfrage '.$inquiry->id);
                });
                $mailed = true;
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return back()->with('status', __($mailed ? 'ui.form.sent_mail' : 'ui.form.sent'));
    }

    private function mailBody(Inquiry $inquiry): string
    {
        return implode("\n", [
            'Typ: '.$inquiry->type,
            'Name: '.$inquiry->name,
            'E-Mail: '.$inquiry->email,
            'Telefon: '.($inquiry->phone ?? '—'),
            'Firma: '.($inquiry->company ?? '—'),
            'Menge: '.($inquiry->quantity ?? '—'),
            'Produkt: '.($inquiry->product_id ?? '—'),
            '',
            $inquiry->message,
        ]);
    }
}
