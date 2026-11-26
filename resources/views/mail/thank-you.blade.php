<x-layout title="Grazie">

    <main class="container my-5">
        <section class="row justify-content-center">
            <article class="col-12 col-md-8 bg-success rounded p-4">
                <h1 class="text-white fs-3 mb-0">
                    {{ session('status', 'Grazie per averci scritto! Ti risponderemo il prima possibile.') }}
                </h1>
            </article>
        </section>
    </main>
</x-layout>
