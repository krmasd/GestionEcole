@extends('template')
@section ('titre')
   Modification 
@endsection
@section ('contenu')
<form action="{{route('eleve.update',$eleve->id)}}" method="POST" enctype="multipart/form-data">
    @csrf 
    @method('put')
    <div class="mb-3">
        <label for="nom" class="form-label">Entrez le nom</label>
        <input type="text" class="form-control @error('nom') is-invalid @enderror"
name="nom" value="{{old ('nom',$eleve->nom)}}" id="nom" placeholder="Votre nom">
            @error('nom')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
    </div>
     <div class="mb-3">
        <label for="prenom" class="form-label">Entrez le prenom</label>
        <input type="text" class="form-control @error('prenom') is-invalid @enderror"
name="prenom" value="{{old ('prenom',$eleve->prenom)}}" id="prenom" placeholder="Votre prenom">
            @error('prenom')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
    </div>
     <div class="mb-3">
        <label for="dateNaiss" class="form-label">Entrez la date de naissance</label>
        <input type="date" class="form-control @error('dateNaiss') is-invalid @enderror"
name="dateNaiss" value="{{old ('dateNaiss',$eleve->dateNaiss)}}" id="dateNaiss" placeholder="Votre dateNaiss">
            @error('dateNaiss')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
    </div>
     <div class="mb-3">
        <label for="email" class="form-label">Entrez l'adresse mail</label>
        <input type="text" class="form-control @error('email') is-invalid @enderror"
name="email" value="{{old ('email',$eleve->email)}}" id="email" placeholder="Votre adresse mail">
            @error('email')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
    </div>
    <input type="file" class="form-control @error ('image') is-invalid @enderror"
name="image" id="image" placehorder="Votre photo" value="{{old('image')}}" >
            @error('image')
                <div class="invalid-feedback">{{$message}}</div>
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
