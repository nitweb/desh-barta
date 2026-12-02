<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DetailsController extends Controller
{
    public function AdCreate()
    {
        return view('admin.details.ad_create');
    } // End Method

    public function AdEdit()
    {
        return view('admin.details.ad_edit');
    } // End Method

    public function BreakingCreate()
    {
        return view('admin.details.breaking_create');
    } // End Method

    public function BreakingEdit()
    {
        return view('admin.details.breaking_edit');
    } // End Method

    public function CampaignCreate()
    {
        return view('admin.details.campaign_create');
    } // End Method

    public function CampaignEdit()
    {
        return view('admin.details.campaign_edit');
    } // End Method

    public function CategoryCreate()
    {
        return view('admin.details.category_create');
    } // End Method

    public function CategoryEdit()
    {
        return view('admin.details.category_edit');
    } // End Method

    public function CommentEdit()
    {
        return view('admin.details.comment_edit');
    } // End Method

    public function EpaperCreate()
    {
        return view('admin.details.epaper_create');
    } // End Method

    public function EpaperEdit()
    {
        return view('admin.details.epaper_edit');
    } // End Method

    public function GalleryCreate()
    {
        return view('admin.details.gallery_create');
    } // End Method

    public function GalleryEdit()
    {
        return view('admin.details.gallery_edit');
    } // End Method

    public function MediaEdit()
    {
        return view('admin.details.media_edit');
    } // End Method

    public function MediaUpload()
    {
        return view('admin.details.media_upload');
    } // End Method

    public function MenuCreate()
    {
        return view('admin.details.menu_create');
    } // End Method

    public function MenuEdit()
    {
        return view('admin.details.menu_edit');
    } // End Method

    public function MessageView()
    {
        return view('admin.details.message_view');
    } // End Method

    public function PageCreate()
    {
        return view('admin.details.page_create');
    } // End Method

    public function PageEdit()
    {
        return view('admin.details.page_edit');
    } // End Method

    public function PollCreate()
    {
        return view('admin.details.poll_create');
    } // End Method

    public function PollEdit()
    {
        return view('admin.details.poll_edit');
    } // End Method

    public function PostCreate()
    {
        return view('admin.details.post_create');
    } // End Method

    public function PostEdit()
    {
        return view('admin.details.post_edit');
    } // End Method

    public function RedirectCreate()
    {
        return view('admin.details.redirect_create');
    } // End Method

    public function RedirectEdit()
    {
        return view('admin.details.redirect_edit');
    } // End Method

    public function RoleCreate()
    {
        return view('admin.details.role_create');
    } // End Method

    public function RoleEdit()
    {
        return view('admin.details.role_edit');
    } // End Method

    public function SubscriberCreate()
    {
        return view('admin.details.subscriber_create');
    } // End Method

    public function SubscriberEdit()
    {
        return view('admin.details.subscriber_edit');
    } // End Method

    public function TagCreate()
    {
        return view('admin.details.tag_create');
    } // End Method

    public function TagEdit()
    {
        return view('admin.details.tag_edit');
    } // End Method

    public function UserCreate()
    {
        return view('admin.details.user_create');
    } // End Method

    public function UserEdit()
    {
        return view('admin.details.user_edit');
    } // End Method

    public function VideoCreate()
    {
        return view('admin.details.video_create');
    } // End Method

    public function VideoEdit()
    {
        return view('admin.details.video_edit');
    } // End Method
}
