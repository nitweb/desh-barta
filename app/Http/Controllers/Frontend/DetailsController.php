<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class DetailsController extends Controller
{
    public function NewsDetails()
    {
        return view('frontend.details.news_details');
    } // End Method

    public function CategoryDetails()
    {
        return view('frontend.details.category_details');
    } // End Method

    public function TagDetails()
    {
        return view('frontend.details.tag_details');
    } // End Method

    public function AuthorDetails()
    {
        return view('frontend.details.author_details');
    } // End Method

    public function VideoDetails()
    {
        return view('frontend.details.video_details');
    } // End Method

    public function PhotoDetails()
    {
        return view('frontend.details.photo_details');
    } // End Method

    public function EpaperDetails()
    {
        return view('frontend.details.epaper_details');
    } // End Method

    public function WeatherDetails()
    {
        return view('frontend.details.weather_details');
    } // End Method

    public function MarketsDetails()
    {
        return view('frontend.details.markets_details');
    } // End Method
}
