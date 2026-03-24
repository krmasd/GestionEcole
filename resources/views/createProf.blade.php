@extends('template')
@section ('titre')
    Ajout d'un professeur
@endsection
@section ('contenu')
<div class="d-flex justify-content-center my-4">
<h1>Création d'un professeur</h1>
</div>
<form action="{{route('professeur.store')}}" method="POST" enctype="multipart/form-data">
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
            <label for="matiere" class="form-label">Entrez la matière </label>
        <input type="text" class="form-control @error ('matiere') is-invalid @enderror"
name="matiere" id="matiere" placehorder="matiere" value="{{old('matiere')}}" required>
            @error('matiere')
                <div class="invalid-feedback">{{$message}}</div>
            @enderror
    <label class="form-label">Selectionnez les classes et le nombre d'heures</label>
        @foreach ($classes as $classe)
        @php
        $checkboxId="check_{$classe->id}";
        $heuresId="heures_{$classe->id}";
            
        @endphp
    <div class="mb-2">
        <input type="checkbox"id="{{$checkboxId}}" data-target="{{$heuresId}}"name="classes_id[]"value="{{$classe->id}}">
        <label for="{{$checkboxId}}">{{$classe->libelle}}</label>
        <label>/ nombres d'heures :</label>
    
@endforeach
    <input type="number" id="{{$heuresId}}" class="form-text" name="heures[{{$classe->id}}]" min="0" step="1" placeholder="0" disabled>
    <div class="control">
        <input type="submit" class="btn btn-primary" value="Envoyer">
    </div>
<script>
    document.querySelectorAll('input[type="checkbox"][data-target]').forEach(cb=>{
        const target = document.getElementById(cb.dataset.target);
        target.disabled= !cb.checked;

        cb.addEventListener('change',()=>{
            target.disabled= !cb.checked;
            if (target.disabled) target.value='';
        });
    });
    </script>
</form>
@endsection