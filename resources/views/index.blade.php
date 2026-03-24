@extends('template')
@section ('titre')
    Les étudiants BTS SIO SLAM
@endsection
@section ('contenu')

<table class="table table-bordered">
  <thead class="table-light">
    <tr>
      <th scope="col">id</th>
      <th scope="col">Nom</th>
      <th scope="col">Prénom</th>
      <th scope="col">Details</th>
      <th scope="col">Supprimer</th>
       <th scope="col">Modifier</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach($eleves as $eleve)
      <tr>
        <th scope="row">{{ $eleve->id }}</th>
        <td>{{ $eleve->nom }}</td>
        <td>{{ $eleve->prenom }}</td>
        <td><a href='{{route('eleve.show',$eleve->id)}}'button type="button" class="btn btn-success ">Voir</button></td>
        <td><form action="{{route('eleve.destroy',$eleve->id)}}" method="POST">
          @csrf
          @method ('DELETE')
          <button class="btn btn-danger" type="submit">Supprimer </button>
        </form> 
        <td><a href='{{route('eleve.edit',$eleve->id)}}' type="button" class="btn btn-warning ">Modifier</button></td>
        <td><form action="{{route('eleve.update',$eleve->id)}}" method="POST">
          @csrf
          @method ('UPDATE')
        </form>
      </td>
      
      </tr>
      
    @endforeach
    <hr>
    <a href='{{route('eleve.create')}}'button type="button" class="btn btn-info">Ajouter</a>
    <div class="d-flex justify-content-center mt-3">
<a href="{{route('pdf')}}" class="btn btn-outline-primary">Générer un PDF</a>
</div>
  </tbody>
</table>
<div class="d-flex">
    {!! $eleves->links()!!}
</div>
@if(session()->has('info'))
    <div class="alert alert-info alert-dismissible fade show js-alert" role="alert">
     <strong> {{session('info')}}</strong>
        </div>
    @endif

<div class="row justify-content-center mb-3">
  <div class="col">
    <div class="select">
      <select class="form-select" onchange="window.location.href=this.value">
        <option value="{{route('eleve.index')}}" @unless($slug) selected @endunless>
          Toutes les classes
        </option>
        @foreach($classes as $classe)
        <option value="{{route('eleve.classe',$classe->slug)}}"{{$slug==$classe->slug ? 'selected':''}}>
          {{$classe->libelle}}
        </option>
        @endforeach
      </select>
    </div>
  </div>
</div>

@endsection



