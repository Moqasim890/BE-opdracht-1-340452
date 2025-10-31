@vite(['resources/css/app.css', 'resources/js/app.js']);

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg border-0 text-center p-5" style="max-width: 600px;">
        <div class="card-body">
            <div class="mb-3">
                <i class="bi bi-emoji-neutral display-1 text-warning"></i>
            </div>
            <h3 class="text-danger fw-bold mb-3">
                Geen allergenen gevonden
            </h3>

            <p class="fs-5 mb-4">
                In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken.
            </p>


            <a href="{{ route('product.index') }}" class="btn btn-secondary mt-3">Terug naar overzicht</a>
        </div>
    </div>
</div>

   <script>
        setTimeout(() => {
            window.location.href = "{{ route('product.index') }}";
        }, 4000);
    </script>

