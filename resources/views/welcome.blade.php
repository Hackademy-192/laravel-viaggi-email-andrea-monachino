<x-layout title="Home">

    <main class="container my-5">
        <div class="row justify-content-center">
            @foreach ($articles as $article)
            <div class="col-12 col-md-5 m-2">
                <div class="card h-100 p-5">
                    <img src="{{ $article['img'] }}" class="card-img-top custom-img" alt="{{ $article['title'] }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mt-3">{{ $article['title'] }}</h5>
                        <p class="card-text">{{ $article['subtitle'] }}</p>
                        <a href="{{ route('article.show', ['id' => $article['id']]) }}" class="btn btn-primary">Leggi l'articolo</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </main>
</x-layout>