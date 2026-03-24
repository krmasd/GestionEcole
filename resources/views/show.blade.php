@extends('template')
@section ('titre')
    Les étudiants BTS SIO SLAM
@endsection
@section('contenu')

<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <img src="../photos/{{$eleve->image}}"> {{$eleve->nom}} {{$eleve->prenom}};
        </p>
    </header>
    <div class="card-content">
        <div class='content'>
            <p>Date de naissance: {{$eleve->dateNaiss}};
                <br>
             Email: {{$eleve->email}};
            </p>
        </div>
    </div>
    <div class="d-flex justify-content-center mt-4">
        <a class="btn btn-info" href="{{url()->previous()}} ">Retour</a>
    </div>
    @endsection