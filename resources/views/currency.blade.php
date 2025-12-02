@include('layouts.header')

<div class="container mx-auto py-8 px-4">
    <div class="max-w-md mx-auto bg-white shadow-lg rounded-lg p-6">
        <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">Currency Converter</h1>

        <form method="GET" action="{{ route('currency') }}" class="space-y-4">
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
                <input type="number" id="amount" name="amount" value="{{ $amount }}" step="0.01" min="0"
                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Enter amount" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="from" class="block text-sm font-medium text-gray-700">From</label>
                    <select id="from" name="from" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @foreach($currencies as $code => $name)
                            <option value="{{ $code }}" {{ $from == $code ? 'selected' : '' }}>{{ $code }} - {{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="to" class="block text-sm font-medium text-gray-700">To</label>
                    <select id="to" name="to" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @foreach($currencies as $code => $name)
                            <option value="{{ $code }}" {{ $to == $code ? 'selected' : '' }}>{{ $code }} - {{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="submit" name="convert" value="1"
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Convert
            </button>
        </form>

        @if($converted !== null)
            <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-md">
                <h3 class="text-lg font-semibold text-green-800">Conversion Result</h3>
                <p class="text-green-700 mt-2">
                    {{ number_format($amount, 2) }} {{ $from }} = {{ number_format($converted, 2) }} {{ $to }}
                </p>
                <p class="text-sm text-green-600 mt-1">
                    Exchange rate: 1 {{ $from }} = {{ number_format($converted / $amount, 4) }} {{ $to }}
                </p>
            </div>
        @endif

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800">Back to Home</a>
        </div>
    </div>
</div>

@include('layouts.footer')