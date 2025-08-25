<?php

namespace App\Providers;


use SleepingOwl\Admin\Providers\AdminSectionsServiceProvider as ServiceProvider;
use AdminSection;
use PackageManager;

class AdminSectionsServiceProvider extends ServiceProvider
{

    /**
     * @var array
     */
    protected $sections = [
        \App\Category::class => 'App\Http\Admin\Categories',
        \App\Product::class => 'App\Http\Admin\Products',
    ];

    /**
     * Register sections.
     *
     * @param \SleepingOwl\Admin\Admin $admin
     * @return void
     */
    public function boot(\SleepingOwl\Admin\Admin $admin)
    {
        parent::boot($admin);
    }

}
