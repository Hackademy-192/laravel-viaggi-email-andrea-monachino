<x-layout title="Dettaglio articolo">
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <img class="img-fluid rounded" src="{{ $article['img'] }}" alt="{{ $article['title'] }}">
            </div>
            <div class="col-12 col-md-6">
                <h2 class="fst-italic">{{ $article['title'] }}</h2>
                <p>{{ $article['detail'] }}</p>
            </div>
        </div>
    </main>
</x-layout>