<!DOCTYPE html>
<html>
<head>
    <title>ERP Dashboard</title>
</head>
<body>
    <h1>ERP Starter Dashboard</h1>

    <h2>Daftar Produk</h2>
    <ul>
        @foreach($products as $product)
            <li>{{ $product['name'] }} Stock: {{ $product['stock'] }}</li>
        @endforeach
    </ul>

    <h2>Daftar Transaksi</h2>
    <ul>
        @foreach($transactions as $transaction)
            <li>
                Invoice: <strong>{{ $transaction['invoice'] }}</strong> | 
                Customer: {{ $transaction['customer'] }} | 
                Total: Rp{{ number_format($transaction['total'], 0, ',', '.') }}
            </li>
        @endforeach
    </ul>
    <h2>Daftar Customers</h2>
    <ul>
        @foreach($customers as $customer)
            <li>{{ $customer['name'] }} - {{ $customer['city'] }}</li>
        @endforeach
    </ul>
</body>
</html>