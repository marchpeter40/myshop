<x-app-layout>
    <div class="p-6 text-center">
        <h1 class="text-2xl font-bold text-green-600">Payment Successful!</h1>
        <p class="mt-2 text-gray-700">Thank you for your order. Your payment has been processed.</p>

        <a href="{{ route('home') }}" class="inline-block px-4 py-2 mt-4 text-white bg-blue-600 rounded">
            Back to Home
        </a>
    </div>
</x-app-layout>
