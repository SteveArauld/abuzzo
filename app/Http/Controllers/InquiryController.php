<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Product;
use App\Support\ShopInfo;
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

        $recipient = ShopInfo::orderRecipient();
        $mailed = false;

        if (is_string($recipient)) {
            try {
                Mail::to($recipient)->send(new InquiryReceived($inquiry->load('product')));
                $mailed = true;
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return back()->with('status', __($mailed ? 'ui.form.sent_mail' : 'ui.form.sent'));
    }
}
