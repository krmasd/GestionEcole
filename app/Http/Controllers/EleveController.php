<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Eleve, Classe};
use App\Http\Requests\EleveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class EleveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($slug=null):View
    {
        $query=$slug ? Classe::whereSlug($slug)->firstOrFail()->eleves() : Eleve::query();
        $eleves=$query->paginate(10);
        $classes=Classe::all();
        return view('index',compact('eleves','classes','slug'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $classes=Classe::all();
      return view('create',compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     * 
     */
   
public function store(EleveRequest $request): RedirectResponse
{
    // Valider les données
    $eleve = $request->validated();

   if ($request->hasFile('image')){
    $telechargement=$request->file('image');
    if ($telechargement->isValid()){;
        $dossier=public_path('/photos');
        $nom=Str::slug($eleve['nom']);
        $prenom=Str::slug($eleve['prenom']);
        $timestamp=time();
        $extension=$telechargement->extension();
        $telechargement->extension();

        $nomImage="{$nom}_{$prenom}_{$timestamp}.{$extension}";

        $telechargement->move($dossier,$nomImage);
        $eleve ['image']=$nomImage;
    }
   }
    // Création de l'élève
    Eleve::create($eleve);

    return redirect()
        ->route('eleve.index')
        ->with('info', "L'élève a bien été créé");
}


    public function show(string $id)
    {
        $eleve=Eleve::findOrFail($id);
        return view ("show",compact('eleve'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $classes=Classe::all();
        $eleve=Eleve::findOrFail($id);
     
    
        return view('edit',compact('eleve', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EleveRequest $request, Eleve $eleve):RedirectResponse
    {
       
        $modif=$request->validated();
        if ($request->hasFile('image')&& $request->file('image')->isValid()){
            $dossier=public_path('photos');

            if ($eleve->image && file_exists($dossier.'/'.$eleve->image)){
                @unlink($dossier.'/'.$eleve->image);
            }

            $nomImage=Str::slug($modif['nom']).'_'.Str::slug($modif['prenom'])
                    . '_'.now()->format('Ymd_His').'.'.$request->file('image')
                     ->extension();

            $request->file('image')->move($dossier,$nomImage);
            $modif['image']=$nomImage;

        }

        $eleve->update($modif);
        return redirect()->route('eleve.index')
            ->with('info',"L'élève a bien été mis à jour");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $eleve=Eleve::findOrFail($id);
        $eleve->delete();
        return back()->with('info',"l'élève a été supprimé");
        
    }

    public function creerPDF(){
        $eleves =DB::table("eleves")
                ->join("classes","classe_id","=","classes.id")
                ->select("eleves.*", "classes.slug")
                ->orderBy('nom')
                ->get() ;
            $data = [
                'titre' => 'Liste des élèves',
                'date' => date("d/m/y") ,
                'eleves'=>$eleves
            ];
        $pdf = PDF::loadView('pdf', $data);
        return $pdf->download('eleve_pdf.pdf');
    }

    
}
