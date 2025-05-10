<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CampaignController
{
    public function viewPersonal()
    {
        $personalCampaigns = [
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],

        ];

        return view('campaigns.personalCampaigns', compact('personalCampaigns'));
    }
    // public function viewPersonal(): View
    // {
    //     return view('campaigns.personalCampaigns');
    // }
    public function viewCharity(): View
    {
        $charityCampaigns = [
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhlYWx0aHxlbnwwfHwwfHx8MA%3D%3D',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],


            // ... more campaigns
        ];
        return view('campaigns.charityCampaigns', compact('charityCampaigns'));
    }
    public function charityCauses(): View
    {
        $charityCausesCampaigns = [
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=600&auto=format&fit=crop&q=60',
                'title' => 'Support My University Education in Yangon',
                'description' => "I'm a second-year engineering student from Mandalay and need help covering tuition and basic expenses.",
                'author' => 'Thura Aung',
                'amount_raised' => 1850,
                'goal' => 2500,
                'percent_funded' => 74,
            ],
            // ... more campaigns
        ];
        return view('campaigns.charity', compact('charityCausesCampaigns'));
      
}
