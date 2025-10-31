

@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('content')
<div class="container mt-4">

    <h2 class="mb-4 text-center">{{ $title }}</h2>

    {{-- ✅ Supplier info --}}
    @if($leverancierHeader)
    <div class="card p-3 mb-4 shadow-sm">
        <h5 class="mb-3">Leveringsinformatie</h5>
        <p><strong>Naam leverancier:</strong> {{ $leverancierHeader->LeverancierNaam }}</p>
        <p><strong>Contactpersoon leverancier:</strong> {{ $leverancierHeader->Contactpersoon }}</p>
        <p><strong>Leveranciernummer:</strong> {{ $leverancierHeader->Leveranciernummer }}</p>
        <p><strong>Mobiel:</strong> {{ $leverancierHeader->Mobiel }}</p>
    </div>
    @endif

    {{-- ✅ Deliveries table --}}
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Naam product</th>
                <th>Datum laatste levering</th>
                <th>Aantal</th>
                <th>Eerstvolgende levering</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($leveringen as $levering)
            <tr>
                <td>{{ $product->Naam }}</td>
                <td>{{ \Carbon\Carbon::parse($levering->DatumLevering)->format('d-m-Y') }}</td>
                <td>{{ $levering->Aantal }}</td>
                <td>
                    @if($levering->DatumEerstVolgendeLevering)
                        {{ \Carbon\Carbon::parse($levering->DatumEerstVolgendeLevering)->format('d-m-Y') }}
                    @else
                        <em>Geen gepland</em>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('product.index') }}" class="btn btn-secondary mt-3">Terug naar overzicht</a>
</div>

