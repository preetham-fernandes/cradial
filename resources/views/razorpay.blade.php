<form action="{{ url('/payment-success') }}" method="POST">
    @csrf
    <script src="https://checkout.razorpay.com/v1/checkout.js"
        data-key="{{ env('RAZORPAY_KEY') }}"
        data-amount="50000"
        data-currency="INR"
        data-order_id="{{ $order['id'] }}"
        data-buttontext="Pay with Razorpay"
        data-name="My App"
        data-description="Test transaction"
        data-image="https://your-logo-url.com/logo.png"
        data-prefill.name="Test User"
        data-prefill.email="user@example.com"
        data-theme.color="#F37254">
    </script>
</form>
