<form class="am-form" method="post" action="{{ route('inquiries.store') }}">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    @if ($product)
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <p class="am-form-product">{{ __('ui.form.product') }}: {{ $product->name }}</p>
    @endif
    @if ($type === 'order')
        <p>{{ __('ui.form.order_note') }}</p>
    @endif
    @if (session('status'))
        <p class="am-status" role="status">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <div class="am-alert" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="am-hp" aria-hidden="true">
        <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>
    <label>{{ __('ui.form.name') }}
        <input name="name" value="{{ old('name') }}" required autocomplete="name">
    </label>
    <label>{{ __('ui.form.email') }}
        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
    </label>
    <label>{{ __('ui.form.phone') }}
        <input name="phone" value="{{ old('phone') }}" autocomplete="tel">
    </label>
    <label>{{ __('ui.form.company') }}
        <input name="company" value="{{ old('company') }}" autocomplete="organization">
    </label>
    @if ($product)
        <label>{{ __('ui.form.quantity') }}
            <input type="number" name="quantity" min="1" max="99" value="{{ old('quantity', 1) }}">
        </label>
    @endif
    <label>{{ __('ui.form.message') }}
        <textarea name="message" rows="6" required>{{ old('message') }}</textarea>
    </label>
    <button class="am-button" type="submit">{{ __('ui.form.send') }}</button>
</form>
