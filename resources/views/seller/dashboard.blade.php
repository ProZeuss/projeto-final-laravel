<x-seller-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold text-dark mb-0">
                Meus Produtos
            </h2>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                + Adicionar Produto
            </a>
        </div>
    </x-slot>
    <div class="py-4">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse (Auth::user()->products as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                </div>
            @empty
                <div class="col-12">
                    <div class="card text-center p-5">
                        <p class="mb-0">Você ainda não cadastrou nenhum produto.</p>
                        <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">Cadastrar meu primeiro produto</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-seller-layout>
