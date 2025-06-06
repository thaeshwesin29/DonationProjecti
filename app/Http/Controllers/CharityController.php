<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Charity;

class CharityController extends Controller
{
    protected $charities;
    protected $relModels;

    public function __construct(Charity $charities)
    {
        $this->charities = $charities;
        $this->relModels = ['medias'];

        parent::__construct($this->charities, false, [], $this->relModels);
    }

    public function filter(Request $request)
    {
        // dd($request);
        $search = $request->input('search');

        $charity = $this->charities->filterByName($search, $this->relModels);

        return view('charity.index', compact('charity'));
    }
}
