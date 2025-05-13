<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FundraiserController
{
    /**
     * Show the fundraiser hero section.
     *
     * Route: GET /fundraiser
     */
    public function FundHeroSection()
    {
        return view('fundraiser.herosection');
    }

    /**
     * Show the page/form to start a new fundraiser.
     *
     * Route: GET /fundraiser/start
     */
    public function StartFundraiser()
    {
        return view('fundraiser.start');
    }

    public function PersonalFundraiser()
    {
        // If you want to pass categories/types from DB, fetch and pass them here.
        // $categories = Category::all();
        // $types = MemberType::all();
        // return view('personal-fundraiser.create', compact('categories', 'types'));

        return view('fundraiser.personalFundraiser');
    }
    public function CharityFundraiser()
    {
        return view('fundraiser.charity-fundraiser');
    }


}
