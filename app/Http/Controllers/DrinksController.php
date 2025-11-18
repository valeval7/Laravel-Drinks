<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DrinksController extends Controller
{
  public function index()
  {
    $drinks = [];

    for ($i = 11000; $i <= 11020; $i++) {
      $response = Http::get("https://www.thecocktaildb.com/api/json/v1/1/lookup.php?i={$i}");
      $drink = $response->json()['drinks'][0] ?? null;

      if (!$drink) continue;

      $ingredients = [];
      for ($x = 1; $x <= 15; $x++) {
        $ing = $drink["strIngredient{$x}"];
        if ($ing) $ingredients[] = $ing;
      }

      $drinks[] = [
        'name' => $drink['strDrink'],
        'image' => $drink['strDrinkThumb'],
        'category' => $drink['strCategory'],
        'alcoholic' => $drink['strAlcoholic'],
        'glass' => $drink['strGlass'],
        'instructions' => $drink['strInstructions'],
        'ingredients' => $ingredients,
      ];
    }

    return view('drinks.index', compact('drinks'));
  }
}
