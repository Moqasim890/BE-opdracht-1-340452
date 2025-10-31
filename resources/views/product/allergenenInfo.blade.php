@vite(['resources/css/app.css', 'resources/js/app.js']);
@section('content')
<div class="card shadow-lg border-0 rounded-4">
    <div class="card-body">
        <h2 class="text-center mb-4 border-bottom pb-2 text-primary fw-bold">Overzicht Allergenen</h2>

        <div class="mb-4">
            <p class="fs-5"><strong>Naam product:</strong> {{ $product->Naam }}</p>
            <p class="fs-5"><strong>Barcode:</strong> {{ $product->Barcode }}</p>
        </div>

        <table class="table table-striped table-hover align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>Naam</th>
                    <th>Omschrijving</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allergenen as $a)
                    <tr>
                        <td>{{ $a->Naam }}</td>
                        <td>{{ $a->Omschrijving }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

           <a href="{{ route('product.index') }}" class="btn btn-secondary mt-3">Terug naar overzicht</a>
    </div>
</div>

