@extends('layouts.app')

@section('content')
    <section class="search">
        <input type="text" placeholder="ما الذي تبحث عنه؟">
    </section>

    <section class="featured">
        <h3>مقترحة لك</h3>
        <div class="grid">
            @foreach ($featured as $p)
                <div class="card">
                    <img src="{{ asset('images/' . $p->image) }}" alt="{{ $p->name }}">
                    <h4>{{ $p->name }}</h4>
                    <p>{{ $p->price }} $</p>
                    <form action="{{ route('cart.add', $p->id) }}" method="POST">
                        @csrf
                        <button type="submit">أضف إلى السلة</button>
                    </form>
                    <a href="{{ route('product.show', $p->slug) }}">عرض المنتج</a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="products">
        <h3>المنتجات</h3>
        <div class="grid">
            @foreach ($products as $product)
                <div class="card">
                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
                    <h4>{{ $product->name }}</h4>
                    <p>{{ $product->price }} $</p>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit">أضف إلى السلة</button>
                    </form>
                    <a href="{{ route('product.show', $product->slug) }}">تفاصيل</a>
                </div>
            @endforeach
        </div>
    </section>
@endsection
