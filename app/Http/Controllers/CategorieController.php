<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Categories;
use DateTime;
use Illuminate\Http\Request;
use Symfony\Component\Console\Input\Input;

class CategorieController extends Controller
{
    public function index() {
        return view('categories.index');
    }
    public Function store(Request $request) {
        $donnees=$request->valiadate([
            'name' => 'required|min:1',
            'price' => 'required|min:3',
            'description' => 'required|min:5|max:225',
        ], [
            'name.required' =>'le champ ne doit pas etre vide',
            'name.min' =>'on doit pas avoir au moins 3 lettres',
            'price.required' =>'le champ ne doit pas etre vide',
            'price.min' =>'on doit avoir au moins 1 chiffre',
            'description.required' =>'le champ nedoit pas etre vide',
            'description.min' =>'on doit avoir au moins  5 lettre'
        ]);
        $name = $donnees['name'];
        $price = $donnees['price'];
        $description = $donnees['description'];

        Categorie::create([
            'name'=> $name, 
            'price'=> $price, 
            'decription'=> $description, 
        ]);
        return redirect('index');
        }
    public function liste () {
        $categories = Categorie::get();
        $date = new DateTime();
           return view('categories.liste',[
            'categories' => $categories,
            'date' => $date
           ]); 

    }
}    
