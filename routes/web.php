<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $trends = [
        [
            'judul' => '#MAKANAN VIRAL',
            'platform' => 'TikTok',
            'link' => 'https://www.tiktok.com/@auranixie/video/7619997719163227412?is_from_webapp=1&sender_device=pc&web_id=7621585592681956885',
            'gambar_file' => 'makanan-viral.jpg'
        ],
        [
            'judul' => '#FASHION & OUTFIT',
            'platform' => 'TikTok',
            'link' => 'https://www.tiktok.com/@nadinegunawann/video/7591752693681491208?is_from_webapp=1&sender_device=pc&web_id=7621585592681956885',
            'gambar_file' => 'foto-outfit.jpg'
        ],
        [
            'judul' => '#HAMPERS & GIFT BOX CUSTOM',
            'platform' => 'TikTok',
            'link' => 'https://www.tiktok.com/@boo.gift.house/video/7604680333321325831?is_from_webapp=1&sender_device=pc&web_id=7621585592681956885',
            'gambar_file' => 'hampers.jpg'
        ],
        [
            'judul' => '#BEAUTY & SKINCARE',
            'platform' => 'TikTok',
            'link' => 'https://www.tiktok.com/@clariceecutie/video/7612559021203262740?is_from_webapp=1&sender_device=pc&web_id=7621585592681956885',
            'gambar_file' => 'skin.jpeg'
        ],
        [
            'judul' => '#GADGET',
            'platform' => 'TikTok',
            'link' => 'https://www.tiktok.com/@kantongajaibofficial/video/7604326084737273096?is_from_webapp=1&sender_device=pc&web_id=7621585592681956885',
            'gambar_file' => 'HP.jpg'
        ],
        [
            'judul' => '#PRINTABLE & DIGITAL PRODUCT',
            'platform' => 'TikTok',
            'link' => 'https://www.tiktok.com/@canvadigitalproducts/video/7548810144373689617?is_from_webapp=1&sender_device=pc&web_id=7621585592681956885',
            'gambar_file' => 'printable.jpg'
        ],
        [
            'judul' => '#PRODUK UNIK',
            'platform' => 'TikTok',
            'link' => 'https://www.tiktok.com/@intikahr/video/7616750221921389844?is_from_webapp=1&sender_device=pc&web_id=7621585592681956885',
            'gambar_file' => 'produk-unik.jpg'
        ],
    ];

    return view('welcome', compact('trends'));
});