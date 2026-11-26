<x-layout title="Singolo Viaggio">

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <img class="img-fluid rounded" src="{{ $travel['img'] }}" alt="{{ $travel['title'] }}">
            </div>
            <div class="col-12 col-md-6">
                <h2 class="fst-italic fw-bold display-5">{{ $travel['title'] }}</h2>
                <p>{{ $travel['details'] }}</p>
                <p class="fw-bold fs-4">{{ $travel['price'] }} €</p>
                <a href="{{ route('info') }}" class="btn btn-primary">Chiedi maggiori informazioni</a>
            </div>
        </div>
    </main>

</x-layout>