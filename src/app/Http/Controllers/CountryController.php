<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CountryController extends Controller
{
    // display all Countries
    public function list(): View
    {
        $items = Country::orderBy('name', 'asc')->get();

        return view(
            'country.list',
            [
                'title' => 'Countries',
                'items' => $items,
            ]
        );
    }
}