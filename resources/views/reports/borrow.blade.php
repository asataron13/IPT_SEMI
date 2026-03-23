<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 12px;
            color: gray;
        }

        .date {
            text-align: right;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #2f3640;
            color: white;
            padding: 8px;
        }

        table td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

        .signature {
            margin-top: 50px;
        }
    </style>
</head>

<body>

<div class="header">
    <div class="title">Equipment Borrowing System</div>
    <div class="subtitle">Borrowing Report</div>
</div>

<div class="date">
    Generated on: {{ date('F d, Y') }}
</div>

<table>
    <tr>
        <th>#</th>
        <th>User</th>
        <th>Item</th>
        <th>Quantity</th>
        <th>Status</th>
        <th>Date Borrowed</th>
    </tr>

    @foreach($borrows as $index => $b)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $b->user->name }}</td>
        <td>{{ $b->item->name }}</td>
        <td>{{ $b->quantity }}</td>
        <td>{{ $b->status }}</td>
        <td>{{ $b->borrow_date }}</td>
    </tr>
    @endforeach

</table>

<div class="footer">
    <div class="signature">
        ___________________________<br>
        Authorized Signature
    </div>
</div>

</body>
</html>
