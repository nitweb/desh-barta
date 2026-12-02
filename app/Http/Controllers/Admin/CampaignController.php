<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CampaignController extends Controller
{
    public function CampaignAdd()
    {
        return view('admin.backend.campaign.campaign_add');
    } // End Method

    public function CampaignEdit()
    {
        return view('admin.backend.campaign.campaign_edit');
    } // End Method
}
