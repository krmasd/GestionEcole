
@extends('template')
@section ('titre')
    Les classes
@endsection
@section ('contenu')


    

@foreach ($classes as $classe)
<div class="card">
  <div class="card-header">
    {{$classe->libelle}}
  </div>
  <div class="card-body">
    <ul class="list-group list-group-flush">
      @foreach($classe->profs as $prof)
        <li class="list-group-item">{{$prof->nom}} {{$prof->prenom}}</li>
      @endforeach
      
    </ul>
  </div>
</div>
<br>
@endforeach
@endsection

