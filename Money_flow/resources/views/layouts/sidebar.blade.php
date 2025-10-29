<nav class="flex flex-col space-y-2 px-4">
    <a href="{{ route('dashboard') }}" class="bg-blue-800 text-white p-2 rounded transition duration-300 hover:bg-white hover:text-blue-800">
        Dashboard
    </a>
    <a href="{{ route('expenses.index') }}" class="bg-blue-800 text-white p-2 rounded transition duration-300 hover:bg-white hover:text-blue-800">
        Expenses
    </a>
    <a href="{{ route('expenses.report') }}" class="bg-blue-800 text-white p-2 rounded transition duration-300 hover:bg-white hover:text-blue-800">
        Expense Report
    </a>
    <a href="{{ route('user.index') }}" class="bg-blue-800 text-white p-2 rounded transition duration-300 hover:bg-white hover:text-blue-800">
        User
    </a>
    <a href="{{ route('user.changePassword') }}" class="bg-blue-800 text-white p-2 rounded transition duration-300 hover:bg-white hover:text-blue-800">
        Change Password
    </a>

  


    
    
    <!-- Transactions Link -->
    <a href="{{ route('transactions.index') }}" class="flex items-center space-x-2 bg-red-800 text-white font-semibold p-3 rounded-lg shadow-md transition duration-300 hover:bg-white hover:text-red-700">
        📑 <span>Transactions</span>
    </a>

    <form method="POST" action="{{ route('logout.perform') }}" class="mt-4">
        @csrf
        <button class="w-full text-left p-2 bg-red-600 text-white rounded transition duration-300 hover:bg-white hover:text-red-600">
            Logout
        </button>
    </form>
</nav>

@php
    $transactions = App\Models\Transaction::latest()->take(5)->get();
@endphp

<!-- Recent Transactions Table -->
<div class="bg-white text-black rounded-lg shadow-md p-4 mt-4">
    <h2 class="text-lg font-bold mb-2">Recent Transactions</h2>

    @if ($transactions->isNotEmpty())
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2 text-left">Title</th>
                    <th class="border p-2 text-right">Amount</th>
                    <th class="border p-2 text-left">Category</th>
                    <th class="border p-2 text-left">Date</th>
                </tr>
            </thead>
            <tbody id="transactionTableBody">
                @foreach ($transactions as $transaction)
                    <tr class="border">
                        <td class="p-2">{{ $transaction->title }}</td>
                        <td class="p-2 text-right {{ $transaction->type == 'income' ? 'text-green-500' : 'text-red-500' }}">
                            ₹{{ number_format($transaction->amount, 2) }}
                        </td>
                        <td class="p-2">{{ $transaction->category }}</td>
                        <td class="p-2">{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-sm text-gray-500">No recent transactions.</p>
    @endif

    <a href="{{ route('transactions.index') }}" class="block mt-2 text-blue-500 text-sm hover:underline">View All Transactions</a>
</div>
