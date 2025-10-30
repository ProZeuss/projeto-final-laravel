@props(['product'])

<div class="card h-100 shadow-sm product-card">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $product->name }}</h5>
        <p class="card-text h4 text-primary">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
        <div class="mt-auto d-flex justify-content-end gap-2">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
            </form>
        </div>
    </div>
</div>
