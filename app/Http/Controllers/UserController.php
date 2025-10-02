<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
  public function index() {
    return 'Liste des Users';
  }
  public function categorie() {
    return 'Liste des categories';
  }
}
