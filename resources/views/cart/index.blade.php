@extends('layouts.app')

@section('content')
    <h3>السلة</h3>

    @if (count($cart) == 0)
        <p>السلة فارغة</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($cart as $item)
                    @php $total += $item['price'] * $item['quantity']; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ $item['price'] }} $</td>
                        <td><a href="{{ route('cart.remove', $item['id']) }}">حذف</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p>المجموع: {{ $total }} $</p>
    @endif

@endsection
