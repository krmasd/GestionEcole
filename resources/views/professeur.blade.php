@extends('template')
@section ('titre')
    Les professeurs
@endsection
@section ('contenu')
<div class="d-flex justify-content-center my-4">
<h1>Les professeurs </h1>
</div>
<div class="d-flex justify-content-center my-4">
  <div row="6">
<a class="btn btn-secondary" href="{{route ('professeur.create')}}">Ajouter un professeur </a>
  </div>
  
</div>
@foreach($profs as $prof)
<div class="card">
  <h5 class="card-header">{{$prof ->nom}}  {{$prof->prenom}}</h5>
  <div class="card-body">
    <h5 class="card-title">Matiere: {{$prof ->matiere}}</h5>
    <p class="card-text">@foreach ($prof->classes as $classe)
                                <li>{{$classe->libelle}} : {{$classe->pivot->nbHeures}} heures </li>
                        @endforeach
    </p>
    <form action="{{route('professeur.destroy',$prof->id)}}" method="POST">
          @csrf
          @method ('DELETE')
          <button class="btn btn-danger" type="submit">Supprimer </button>
        </form> 

  </div>
</div>
<br>
<
@endforeach
<div class="d-flex">
    {!! $profs->links()!!}
</div>
@if(session()->has('info'))
    <div class="alert alert-info alert-dismissible fade show js-alert" role="alert">
     <strong> {{session('info')}}</strong>
        </div>
    @endif


 


@endsection