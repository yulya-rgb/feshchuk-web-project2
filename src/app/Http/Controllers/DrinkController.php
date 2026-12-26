<?php

namespace App\Http\Controllers;

use App\Http\Requests\DrinkRequest;
use App\Models\Category;
use App\Models\Country;
use App\Models\Drink;
use Illuminate\Http\RedirectResponse;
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
        $categories = Category::orderBy('name', 'asc')->get();

        return view(
            'drink.form',
            [
                'title' => 'Add new drink',
                'drink' => new Drink(),
                'countries' => $countries,
                'categories' => $categories,
            ]
        );
    }

    // validate and save Drink data
    private function saveDrinkData(Drink $drink, DrinkRequest $request): void
    {
        $validatedData = $request->validated();

        $drink->fill($validatedData);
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
    }

    // create new Drink entry
    public function put(DrinkRequest $request): RedirectResponse
    {
        $drink = new Drink();
        $this->saveDrinkData($drink, $request);

        return redirect('/drinks');
    }

    // display Drink edit form
    public function update(Drink $drink): View
    {
        $countries = Country::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();

        return view(
            'drink.form',
            [
                'title' => 'Edit drink',
                'drink' => $drink,
                'countries' => $countries,
                'categories' => $categories,
            ]
        );
    }

    // update Drink data
    public function patch(Drink $drink, DrinkRequest $request): RedirectResponse
    {
        $this->saveDrinkData($drink, $request);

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