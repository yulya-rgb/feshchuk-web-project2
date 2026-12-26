<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class CountryController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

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

    // display new Country form
    public function create(): View
    {
        return view(
            'country.form',
            [
                'title' => 'Add new country',
                'country' => new Country(),
            ]
        );
    }

    // create new Country
    public function put(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $country = new Country();
        $country->name = $validatedData['name'];
        $country->save();

        return redirect('/countries');
    }

    // display Country editing form
    public function update(Country $country): View
    {
        return view(
            'country.form',
            [
                'title' => 'Edit country',
                'country' => $country,
            ]
        );
    }

    // update existing Country data
    public function patch(Country $country, Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $country->name = $validatedData['name'];
        $country->save();

        return redirect('/countries');
    }

    // delete Country
    public function delete(Country $country): RedirectResponse
    {
        // this is a good place to check if country has related Drink items and if so, prevent deletion
        $country->delete();

        return redirect('/countries');
    }
}