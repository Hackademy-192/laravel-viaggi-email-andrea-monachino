<x-layout title="Richiedi un preventivo">

    <main class="container my-5">
        <section class="row justify-content-center">
            <article class="col-12 col-md-6">
                <h2>Compila il form per un preventivo</h2>
                <form method="POST" action="{{ route('send_email') }}">
                    @csrf
                    <div class="my-3">
                        <label for="username" class="form-label">Nome</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}">
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="my-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Che destinazione ti interessa?</label>
                        <textarea id="description" class="form-control @error('description') is-invalid @enderror" rows="5" name="description">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Invia</button>
                </form>
            </article>
        </section>
    </main>

</x-layout>
