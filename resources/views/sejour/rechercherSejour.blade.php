@extends('layouts/master')
@section('content')
    <form method="POST" action="{{ route('searchResultSejours') }}">
        @csrf
    <div class="col-md-6 well well-md">
        <h1>Recherche de Séjour</h1>
        <div class="form-group">
            <label>Rechercher par le client :</label>
            <input type="text" class="form-control" name="recherche" placeholder="Saisissez le nom d'un client...">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-default btn-primary"><span class="glyphicon glyphicon-ok"></span>
                Valider
            </button>
            <button type="button" class="btn btn-default btn-primary"
                    onclick="{ window.location = '/home'; }">
                <span class="glyphicon glyphicon-remove"></span> Annuler
            </button>
        </div>
    </div>
    </form>
@endsection
