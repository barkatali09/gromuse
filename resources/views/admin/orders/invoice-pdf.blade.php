<!DOCTYPE html>
<html>

<head>
    <title>Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
        }
    </style>

</head>

<body>

    <h2>
        {{ $setting?->site_name }}
    </h2>

    <p>
        Order ID: #{{ $order->id }}
    </p>

    <p>
        Customer: {{ $order->user->name }}
    </p>


    <table>

        <tr>
            <th>
                Product
            </th>

            <th>
                Quantity
            </th>

            <th>
                Price
            </th>
        </tr>


        @foreach($order->items as $item)

        <tr>

            <td>
                {{ $item->product->name }}
            </td>

            <td>
                {{ $item->quantity }}
            </td>

            <td>
                {{ $item->price }}
            </td>

        </tr>

        @endforeach


    </table>


    <h3>
        Total: {{ $order->total }}
    </h3>


</body>

</html>