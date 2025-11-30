<?php

namespace App\Traits;

trait FileInfo
{

    /*
    |--------------------------------------------------------------------------
    | File Information
    |--------------------------------------------------------------------------
    |
    | This trait basically contain the path of files and size of images.
    | All information are stored as an array. Developer will be able to access
    | this info as method and property using FileManager class.
    |
    */

    public function fileInfo()
    {
        $data['withdrawVerify'] = [
            'path' => 'assets/images/verify/withdraw'
        ];
        
        $data['depositVerify'] = [
            'path'      => 'assets/images/verify/deposit'
        ];

        $data['verify'] = [
            'path'      => 'assets/verify'
        ];

        $data['default'] = [
            'path'      => 'assets/images/general/default.png',
        ];

        $data['withdrawMethod'] = [
            'path'      => 'assets/images/withdraw/method',
            'size'      => '800x800',
        ];

        $data['ticket'] = [
            'path'      => 'assets/support',
        ];

        $data['logoIcon'] = [
            'path'      => 'assets/images/general',
        ];

        $data['favicon'] = [
            'size'      => '128x128',
        ];

        $data['extensions'] = [
            'path'      => 'assets/images/plugins',
            'size'      => '36x36',
        ];

        $data['seo'] = [
            'path'      => 'assets/images/seo',
            'size'      => '1180x600',
        ];
        $data['userProfile'] = [
            'path'      => 'assets/images/user/profile',
            'size'      => '350x300',
        ];

        $data['adminProfile'] = [
            'path'      => 'assets/admin/images/profile',
            'size'      => '400x400',
        ];

        $data['product'] = [
            'path'      => 'assets/images/frontend/product',
            'size'      => '855x550',
            'thumb'      => '304x220',
        ];

        $data['productFile'] = [
            'path'      => 'assets/images/frontend/productFile',
        ];

        $data['language'] = [
            'path' => 'assets/images/language',
            'size' => '50x50'
        ];

        $data['frontend'] = [
            'path'   => 'assets/images/frontend',
        ];

        $data['banner'] = [
            'path'      => 'assets/images/frontend/banner',
        ];
 
        $data['villas'] = [
            'path'      => 'assets/images/frontend/villas',
        ];

        $data['why_choose_us'] = [
            'path'      => 'assets/images/frontend/why_choose_us',
        ];

        $data['service'] = [
            'path'      => 'assets/images/frontend/service',
        ];

        $data['gallery'] = [
            'path'      => 'assets/images/frontend/gallery',
        ];

        $data['testimonials'] = [
            'path'      => 'assets/images/frontend/testimonials',
        ];

        $data['reservation'] = [
            'path'      => 'assets/images/frontend/Reservation',
        ];

        $data['blog'] = [
            'path'      => 'assets/images/frontend/blog',
        ];

        $data['about'] = [
            'path'      => 'assets/images/frontend/about',
        ];

        $data['about_gallery'] = [
            'path'      => 'assets/images/frontend/about_gallery',
        ];

        $data['about_feature'] = [
            'path'      => 'assets/images/frontend/about_feature',
        ];
                
        $data['amenities_and_services'] = [
            'path'      => 'assets/images/frontend/amenities_and_services',
        ];

        $data['villa_page'] = [
            'path'      => 'assets/images/frontend/villa_page',
        ];

        $data['villa'] = [
            'path'      => 'assets/images/backend/villa',
            'size' => '1920x890',
            'thumb' => '960x445'
        ];


        return $data;
    }
}
