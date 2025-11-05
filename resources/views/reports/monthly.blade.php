<!DOCTYPE html>
<html>
<head>
    <title>Monthly Report - {{ $budgetProfile->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .summary { margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .positive { color: green; }
        .negative { color: red; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Monthly Financial Report</h1>
        <h2>{{ $budgetProfile->name }}</h2>
        <p>{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</p>
    </div>

    <div class="summary">
        <h3>Summary</h3>
        <p><strong>Total Income:</strong> ${{ number_format($totalIncome, 2) }}</p>
        <p><strong>Total Expenses:</strong> ${{ number_format($totalExpense, 2) }}</p>
        <p><strong>Net:</strong> <span class="{{ $net >= 0 ? 'positive' : 'negative' }}">${{ number_format($net, 2) }}</span></p>
    </div>

    <div>
        <h3>Spending by Category</h3>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($spendingByCategory as $item)
                    <tr>
                        <td>{{ $item['category'] }}</td>
                        <td>${{ number_format($item['amount'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        <h3>Transactions</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_date->format('M d, Y') }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td>{{ $transaction->category ? $transaction->category->name : 'Uncategorized' }}</td>
                        <td>{{ ucfirst($transaction->type) }}</td>
                        <td class="{{ $transaction->type === 'income' ? 'positive' : 'negative' }}">
                            ${{ number_format($transaction->amount, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
