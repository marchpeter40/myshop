@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 text-center fw-bold">Checkout</h2>

    <div class="row g-4">

        {{-- LEFT SIDE: Payment Form --}}
        <div class="col-lg-7">
            <div class="p-4 border-0 shadow-sm card">
                <h5 class="mb-3 fw-bold">Billing Information</h5>

                <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3 row">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" required class="form-control" value="{{ auth()->user()->name }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" required class="form-control" value="{{ auth()->user()->email }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" required class="form-control" placeholder="09XXXXXXXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" required class="form-control" placeholder="Complete Address">
                        </div>
                    </div>

                    <hr>

                    <h5 class="mt-3 mb-2 fw-bold">Payment Method</h5>

                    <select name="payment_method" id="payment_method" class="mb-3 form-select" required>
                        <option value="">Select Payment Method</option>
                        <option value="paypal">PayPal</option>
                        <option value="gcash">GCash</option>
                        <option value="bank">Bank Transfer</option>
                    </select>

                    {{-- GCash Upload --}}
                    <div id="gcash_section" class="mb-3 d-none">
                        <label class="form-label">Upload GCash Receipt</label>
                        <input type="file" name="gcash_receipt" class="form-control">
                    </div>

                    {{-- Bank Upload --}}
                    <div id="bank_section" class="mb-3 d-none">
                        <label class="form-label">Upload Bank Deposit Receipt</label>
                        <input type="file" name="bank_receipt" class="form-control">
                    </div>

                    {{-- PAYPAL BUTTON --}}
                    <div id="paypal_section" class="d-none">
                        <label class="mb-2 form-label fw-bold">Pay with PayPal</label>
                        <div id="paypal-button-container"></div>
                    </div>

                    <button type="submit" id="placeOrderBtn" class="mt-3 btn btn-dark w-100">
                        Place Order
                    </button>
                </form>
            </div>
        </div>

        {{-- RIGHT SIDE: ORDER SUMMARY --}}
        <div class="col-lg-5">
            <div class="p-4 border-0 shadow-sm card">
                <h5 class="mb-3 fw-bold">Order Summary</h5>

                @foreach($cartItems as $item)
                <div class="mb-2 d-flex justify-content-between">
                    <div>
                        <strong>{{ $item->product->name }}</strong>
                        <p class="m-0 text-muted">Qty: {{ $item->quantity }}</p>
                    </div>
                    <p class="fw-bold">₱{{ number_format($item->price * $item->quantity, 2) }}</p>
                </div>
                <hr>
                @endforeach

                <div class="d-flex justify-content-between">
                    <h5 class="fw-bold">Total</h5>
                    <h5 class="fw-bold text-success">₱{{ number_format($total, 2) }}</h5>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- PAYPAL SDK --}}
<script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID') }}&currency=PHP"></script>

<script>
document.getElementById('payment_method').addEventListener('change', function() {
    let method = this.value;

    document.getElementById('gcash_section').classList.add('d-none');
    document.getElementById('bank_section').classList.add('d-none');
    document.getElementById('paypal_section').classList.add('d-none');

    document.getElementById('placeOrderBtn').classList.remove('d-none');

    if (method === "gcash") {
        document.getElementById('gcash_section').classList.remove('d-none');
    }
    if (method === "bank") {
        document.getElementById('bank_section').classList.remove('d-none');
    }
    if (method === "paypal") {
        document.getElementById('paypal_section').classList.remove('d-none');
        document.getElementById('placeOrderBtn').classList.add('d-none');
    }
});

paypal.Buttons({
    createOrder: function(data, actions) {
        return fetch("/checkout/create", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json"
            },
        })
        .then(res => res.json())
        .then(order => order.id);
    },
    onApprove: function(data, actions) {
        return fetch("/checkout/capture", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ orderID: data.orderID })
        })
        .then(res => res.json())
        .then(() => {
            window.location.href = "/checkout/success";
        });
    }
}).render('#paypal-button-container');

</script>

@endsection
