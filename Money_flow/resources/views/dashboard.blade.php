        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Dashboard</title>
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                function showSection(section) {
                    // Hide all sections
                    document.getElementById('expense-summary').classList.add('hidden');
                    document.getElementById('add-income-form').classList.add('hidden');
                    document.getElementById('add-expense-form').classList.add('hidden');
                    document.getElementById('transaction-section').classList.add('hidden');

                    // Show the selected section
                    document.getElementById(section).classList.remove('hidden');
                }

                function toggleDropdown() {
                    document.getElementById('financial-dropdown').classList.toggle('hidden');
                }
            </script>
        </head>
        <body class="bg-gray-100 text-black">
            <div class="flex">
                <!-- Sidebar -->
                <aside class="w-72 min-h-screen p-6 bg-red-700 shadow-xl text-white">
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 bg-white text-red-700 font-bold text-3xl flex items-center justify-center rounded-full mb-4 shadow-lg">
                            {{ Auth::user()->name[0] }}
                        </div>
                        <h2 class="font-semibold text-xl">{{ Auth::user()->name }}</h2>
                        <span class="text-sm text-green-300 mb-4">● Online</span>
                    </div>

                    <nav class="flex flex-col space-y-3">
                        <button onclick="showSection('expense-summary')" class="flex items-center space-x-2 bg-red-800 text-white font-semibold p-3 rounded-lg shadow-md hover:bg-white hover:text-red-700 transition duration-300">
                            🏠 <span>Dashboard</span>
                        </button>

                        <div class="bg-red-800 text-white rounded-lg shadow-md">
                            <button onclick="toggleDropdown()" class="p-3 w-full flex justify-between items-center font-semibold hover:bg-white hover:text-red-700 rounded-t-lg transition duration-300">
                                📊 Financial Records <span>▼</span>
                            </button>
                            <div id="financial-dropdown" class="hidden flex flex-col pl-4 text-sm">
                                <button onclick="showSection('add-income-form')" class="hover:bg-white hover:text-red-700 p-2 rounded-lg">➕ Add Income</button>
                                <button onclick="showSection('add-expense-form')" class="hover:bg-white hover:text-red-700 p-2 rounded-lg">➖ Add Expenses</button>
                            </div>
                        </div>

                        <button onclick="showSection('transaction-section')" class="flex items-center space-x-2 bg-red-800 text-white font-semibold p-3 rounded-lg shadow-md hover:bg-white hover:text-red-700 transition duration-300">
                            📑 <span>Transactions</span>
                        </button>

                        <a href="#" class="flex items-center space-x-2 bg-red-800 text-white font-semibold p-3 rounded-lg shadow-md hover:bg-white hover:text-red-700 transition duration-300">
                            🔑 <span>Change Password</span>
                        </a>

                        <form method="POST" action="{{ route('logout.perform') }}" class="mt-4">
                            @csrf
                            <button class="w-full flex items-center space-x-2 p-3 bg-red-900 text-white rounded-lg shadow-md hover:bg-white hover:text-red-700 transition duration-300">
                                🚪 <span>Logout</span>
                            </button>
                        </form>
                    </nav>
                </aside>

                <!-- Main Content -->
                <main class="flex-1 p-6 bg-black text-white">
                    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

                    <!-- Expense Summary Cards (default visible) -->
                    <div id="expense-summary" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 p-6 rounded-lg bg-gray-800 shadow-lg">
                        <div class="bg-blue-500 p-4 rounded-lg text-center text-white shadow-md">
                            <h3>Today's Expense</h3>
                            <div class="text-2xl font-bold">₹ 0</div>
                        </div>
                        <div class="bg-yellow-500 p-4 rounded-lg text-center text-white shadow-md">
                            <h3>Yesterday's Expense</h3>
                            <div class="text-2xl font-bold">₹ 0</div>
                        </div>
                        <div class="bg-green-500 p-4 rounded-lg text-center text-white shadow-md">
                            <h3>Last 7 Days Expense</h3>
                            <div class="text-2xl font-bold">₹ 0</div>
                        </div>
                        <div class="bg-red-500 p-4 rounded-lg text-center text-white shadow-md">
                            <h3>Last 30 Days Expense</h3>
                            <div class="text-2xl font-bold">₹ 0</div>
                        </div>
                    </div>

                    <!-- Income Form -->
        <div id="add-income-form" class="hidden">
            <form action="{{ route('income.store') }}" method="POST" class="bg-gray-800 p-6 rounded-lg shadow-lg">
                @csrf
                <h2 class="text-lg font-semibold mb-4">Add Income</h2>

                <label class="block">Income Source:</label>
                <input type="text" name="income_source" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white" placeholder="Enter source">

                <label class="block">Amount:</label>
                <input type="number" name="amount" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white" placeholder="Enter amount">

                <label class="block">Date Received:</label>
                <input type="date" name="date_received" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white">

                <label class="block">Income Category:</label>
                <select name="income_category" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white">
                    <option value="Job">Job</option>
                    <option value="Freelance">Freelance</option>
                    <option value="Business">Business</option>
                </select>

                <label class="block">Payment Method:</label>
                <select name="payment_method" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white">
                    <option value="Cash">Cash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>

                <label class="block">Notes (Optional):</label>
                <textarea name="description" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white" placeholder="Additional details"></textarea>

                <button type="submit" class="bg-green-500 p-2 rounded w-full text-white">Save Income</button>
            </form>
        </div>

        <!-- Expense Form -->
        <div id="add-expense-form" class="hidden">
            <form action="{{ route('expense.store') }}" method="POST" class="bg-gray-800 p-6 rounded-lg shadow-lg">
                @csrf
                <h2 class="text-lg font-semibold mb-4">Add Expense</h2>

                <label class="block">Expense Title:</label>
                <input type="text" name="expense_title" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white" placeholder="Enter title">

                <label class="block">Amount:</label>
                <input type="number" name="amount" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white" placeholder="Enter amount">

                <label class="block">Date of Expense:</label>
                <input type="date" name="date_of_expense" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white">

                <label class="block">Expense Category:</label>
                <select name="expense_category" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white">
                    <option value="Food">Food</option>
                    <option value="Rent">Rent</option>
                    <option value="Transport">Transport</option>
                    <option value="Utilities">Utilities</option>
                    <option value="Entertainment">Entertainment</option>
                    <option value="Other">Other</option>
                </select>

                    <label class="block">Payment Method:</label>
                    <select name="payment_method" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white">
                        <option val ue="Cash">Cash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="UPI">UPI</option>
                    </select>
                    <label class="block">Upload Bill:</label>
        <input type="file" name="bill" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white">

                <label class="block">Notes (Optional):</label>
                <textarea name="description" class="w-full p-2 mb-2 border rounded bg-gray-700 text-white" placeholder="Additional details"></textarea>

                <button type="submit" class="bg-red-500 p-2 rounded w-full text-white">Save Expense</button>
            </form>
        </div>

                    <!-- Transactions Section -->
                    <div id="transaction-section" class="hidden bg-white text-black rounded-lg shadow-md p-4 mt-4">
                        <h2 class="text-lg font-bold mb-2">Recent Transactions</h2>

                        @php
                            $transactions = App\Models\Transaction::latest()->take(5)->get();
                        @endphp

                        @if ($transactions->isNotEmpty())
                            <table class="w-full border-collapse border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-200">
                                        <th class="border p-2">Title</th>
                                        <th class="border p-2">Amount</th>
                                        <th class="border p-2">Category</th>
                                        <th class="border p-2">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transactions as $transaction)
                                        <tr class="border">
                                            <td class="p-2">{{ $transaction->title }}</td>
                                            <td class="p-2">{{ $transaction->amount }}</td>
                                            <td class="p-2">{{ $transaction->category }}</td>
                                            <td class="p-2">{{ $transaction->date }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p>No recent transactions.</p>
                        @endif
                    </div>

            

                </main>
            </div>
        </body>
        </html>
