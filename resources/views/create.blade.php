@extends('template')
@section ('titre')
    Ajouter un etudiant
@endsection
@section ('contenu')

<form action="{{route('eleve.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="nom" class="form-label">Entrez le nom </label>
        <input type="text" class="form-control @error ('nom') is-invalid @enderror"
name="nom" id="nom" placeholder="Votre nom" value="{{old('nom')}}" required>
            @error('nom')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
            <label for="prenom" class="form-label">Entrez le prenom </label>
        <input type="text" class="form-control @error ('prenom') is-invalid @enderror"
name="prenom" id="prenom" placeholder="Votre prenom" value="{{old('prenom')}}" required>
            @error('prenom')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
            <label for="dateNaiss" class="form-label">Entrez la date de naissance </label>
        <input type="date" class="form-control @error ('dateNaiss') is-invalid @enderror"
name="dateNaiss" id="dateNaiss" placehorder="jj/mm/aaaa" value="{{old('dateNaiss')}}" required>
            @error('dateNaiss')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
            <label for="email" class="form-label">Entrez le mail</label>
        <input type="text" class="form-control @error ('email') is-invalid @enderror"
name="email" id="email" placehorder="Votre email" value="{{old('email')}}" required>
            {{-- @error('email')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror --}}

        
      <input type="file" 
       class="form-control @error('image') is-invalid @enderror"
       name="image" 
       id="image"
       placeholder="Votre photo">
@error('image')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror


    </div>
    <div class="mb-3">
    <label class="label">Classe</label>
    <select class="form-select" name="classe_id">
        @foreach($classes as $classe)
            <option value="{{$classe->id}}">{{$classe->libelle}}</option>
        @endforeach
    </select>
</div>

    <div class="control">
        <input type="submit" class="btn btn-primary" value="Envoyer">
    </div>
</div>

</form>


    @endsection
