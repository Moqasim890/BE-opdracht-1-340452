

@vite(['resources/css/app.css', 'resources/js/app.js'])

@section('content')
<div class="container mt-4">

    <h2 class="mb-4 text-center">{{ $title }}</h2>

    {{-- ✅ Supplier info --}}
@isset($leverancierHeader)
<div class="card p-3 mb-4 shadow-sm">
    <h5 class="mb-3">Leveringsinformatie</h5>
    <p><strong>Naam leverancier:</strong> {{ $leverancierHeader->LeverancierNaam }}</p>
    <p><strong>Contactpersoon leverancier:</strong> {{ $leverancierHeader->Contactpersoon }}</p>
    <p><strong>Leveranciernummer:</strong> {{ $leverancierHeader->Leveranciernummer }}</p>
    <p><strong>Mobiel:</strong> {{ $leverancierHeader->Mobiel }}</p>
</div>
@endisset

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
            {{-- 🟡 Unhappy scenario message inside table --}}
            <tr>
                <td colspan="4" class="text-center">
                    <div class="alert alert-warning mb-0">
                        Er is van dit product op dit moment geen voorraad aanwezig,
                        de verwachte eerstvolgende levering is:
                        <strong>
                            {{ $volgendeLevering
                                ? \Carbon\Carbon::parse($volgendeLevering)->format('d-m-Y')
                                : 'Onbekend' }}
                        </strong>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <a href="{{ route('product.index') }}" class="btn btn-secondary mt-3">Terug naar overzicht</a>

    {{-- 🕒 Redirect after 4 seconds --}}
    <script>
        setTimeout(() => {
            window.location.href = "{{ route('product.index') }}";
        }, 10000);
    </script>
</div>

