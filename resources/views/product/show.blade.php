@extends('layouts.app')

@section('content')
    <div class="product-detail">
        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
        <h2>{{ $product->name }}</h2>
        <p>{{ $product->description }}</p>
        <p>السعر: {{ $product->price }} $</p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button type="submit">أضف إلى السلة</button>
        </form>
    </div>
@endsection
