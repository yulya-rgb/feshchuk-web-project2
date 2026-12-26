<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Drink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class DrinkController extends Controller implements HasMiddleware
{
    // call auth middleware
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    // display all Drinks
    public function list(): View
    {
        $items = Drink::orderBy('name', 'asc')->get();

        return view(
            'drink.list',
            [
                'title' => 'Drinks',
                'items' => $items
            ]
        );
    }

    // display new Drink form
    public function create(): View
    {
        $countries = Country::orderBy('name', 'asc')->get();

        return view(
            'drink.form',
            [
                'title' => 'Add new drink',
                'drink' => new Drink(),
                'countries' => $countries,
            ]
        );
    }

    // create new Drink entry
    public function put(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|min:3|max:256',
            'country_id' => 'required',
            'description' => 'nullable',
            'price' => 'nullable|numeric',
            'year' => 'numeric',
            'image' => 'nullable|image',
            'display' => 'nullable',
        ]);

        $drink = new Drink();
        $drink->name = $validatedData['name'];
        $drink->country_id = $validatedData['country_id'];
        $drink->description = $validatedData['description'];
        $drink->price = $validatedData['price'];
        $drink->year = $validatedData['year'];
        $drink->display = (bool) ($validatedData['display'] ?? false);

        if ($request->hasFile('image')) {
            // here you can add code that deletes old image file when new one is uploaded
            $uploadedFile = $request->file('image');
            $extension = $uploadedFile->clientExtension();
            $name = uniqid();
            $drink->image = $uploadedFile->storePubliclyAs(
                '/',
                $name . '.' . $extension,
                'uploads'
            );
        }

        $drink->save();

        return redirect('/drinks');
    }

    // display Drink edit form
    public function update(Drink $drink): View
    {
        $countries = Country::orderBy('name', 'asc')->get();

        return view(
            'drink.form',
            [
                'title' => 'Edit drink',
                'drink' => $drink,
                'countries' => $countries,
            ]
        );
    }

    // update Drink data
    public function patch(Drink $drink, Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|min:3|max:256',
            'country_id' => 'required',
            'description' => 'nullable',
            'price' => 'nullable|numeric',
            'year' => 'numeric',
            'image' => 'nullable|image',
            'display' => 'nullable',
        ]);

        $drink->name = $validatedData['name'];
        $drink->country_id = $validatedData['country_id'];
        $drink->description = $validatedData['description'];
        $drink->price = $validatedData['price'];
        $drink->year = $validatedData['year'];
        $drink->display = (bool) ($validatedData['display'] ?? false);

        if ($request->hasFile('image')) {
            // here you can add code that deletes old image file when new one is uploaded
            $uploadedFile = $request->file('image');
            $extension = $uploadedFile->clientExtension();
            $name = uniqid();
            $drink->image = $uploadedFile->storePubliclyAs(
                '/',
                $name . '.' . $extension,
                'uploads'
            );
        }

        $drink->save();

        return redirect('/drinks/update/' . $drink->id);
    }

    // delete Drink
    public function delete(Drink $drink): RedirectResponse
    {
        if ($drink->image) {
            unlink(getcwd() . '/images/' . $drink->image);
        }

        $drink->delete();

        return redirect('/drinks');
    }
}