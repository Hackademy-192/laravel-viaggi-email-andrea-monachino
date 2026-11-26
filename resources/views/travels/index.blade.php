<x-layout title="Viaggi disponibili">

    <main class="container my-5">
        <div class="row justify-content-center">
            @foreach ($travels as $travel)
            <div class="col-12 col-md-5 m-2">
                <div class="card h-100 p-5">
                    <img src="{{ $travel['img'] }}" class="card-img-top custom-img" alt="{{ $travel['title'] }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mt-3">{{ $travel['title'] }}</h5>
                        <p class="card-text">{{ $travel['subtitle'] }}</p>
                        <a href="{{ route('travels.trip', ['id' => $travel['id']]) }}" class="btn btn-primary">Maggiori informazioni</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </main>

</x-layout>