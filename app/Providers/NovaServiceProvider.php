<?php

namespace App\Providers;

use App\Nova\Car;
use App\Nova\Blog;
use App\Nova\User;
use App\Nova\Offer;
use App\Nova\Order;
use App\Nova\Winch;
use App\Nova\Branch;
use App\Nova\QRCode;
use App\Nova\Slider;
use App\Nova\Vendor;
use App\Nova\Product;
use App\Nova\Voucher;
use App\Nova\Category;
use App\Nova\Services;
use App\Nova\TimeSlot;
use Laravel\Nova\Nova;
use App\Nova\Technician;
use App\Nova\WorkingDay;
use App\Nova\ServiceType;
use App\Nova\UserRequest;
use App\Nova\BranchUpdate;
use App\Nova\VendorUpdate;
use Laravel\Nova\Menu\Menu;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Text;
use App\Nova\MaintenanceCenter;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Menu\MenuItem;
use App\Observers\BranchObserver;
use Laravel\Nova\Fields\Markdown;
use Laravel\Nova\Menu\MenuSection;
use Anaseqal\NovaImport\NovaImport;
use App\Nova\MaintenanceCenterAdmin;
use App\Nova\QRCodeBatch;
use Illuminate\Support\Facades\Gate;
use Spatie\NovaTranslatable\Translatable;
use Laravel\Nova\NovaApplicationServiceProvider;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
	public function boot()
	{
		parent::boot();

		Translatable::defaultLocales(['en', 'ar']);

		Nova::userTimezone(function (Request $request) {
			return 'Africa/Cairo';
		});

		Nova::mainMenu(function (Request $request) {
			return [
				MenuSection::make(__('Users & Staff'), [
					MenuItem::resource(User::class),
					MenuItem::resource(Technician::class),
				])->icon('users')->collapsable(),

				MenuSection::make(__('Business Management'), [
					MenuItem::resource(Vendor::class),
					MenuItem::resource(Branch::class),
					MenuItem::resource(MaintenanceCenter::class),
					MenuItem::resource(MaintenanceCenterAdmin::class),
					MenuItem::resource(TimeSlot::class),
				])->icon('')->collapsable(),

				MenuSection::make(__('Services & Products'), [
					MenuItem::resource(Category::class),
					MenuItem::resource(Product::class),
					MenuItem::resource(ServiceType::class),
					MenuItem::resource(Services::class),
					MenuItem::resource(Winch::class),
				])->icon('shopping-bag')->collapsable(),

				MenuSection::make(__('Orders & Requests'), [
					MenuItem::resource(Order::class),
					MenuItem::resource(UserRequest::class),
					MenuItem::resource(VendorUpdate::class),
					MenuItem::resource(BranchUpdate::class),
				])->icon('clipboard')->collapsable(),

				MenuSection::make(__('Marketing'), [
					MenuItem::resource(Blog::class),
					MenuItem::resource(Slider::class),
					MenuItem::resource(Offer::class),
					MenuItem::resource(Car::class),
				])->icon('speakerphone')->collapsable(),

				MenuSection::make(__('Promotions'), [
					MenuItem::resource(QRCode::class),
					MenuItem::resource(QRCodeBatch::class),
					MenuItem::resource(Voucher::class),
				])->icon('qrcode')->collapsable(),

				MenuSection::make(__('Settings'), [
					MenuItem::link(__('General Settings'), '/nova-settings'),
				])
				->icon('cog')
				->collapsable(),
			];
		});

		\Outl1ne\NovaSettings\NovaSettings::addSettingsFields([
			Text::make(__('Phone'), 'phone'),
			Text::make(__('Email'), 'email'),
			Text::make(__('Address'), 'address'),
			Text::make(__('Map Link'), 'map_link'),

			MenuSection::make(__('Social Media'), [
				Text::make(__('Facebook'), 'facebook'),
				Text::make(__('Twitter'), 'twitter'),
				Text::make(__('Instagram'), 'instagram'),
				Text::make(__('Linkedin'), 'linkedin'),
				Text::make(__('Youtube'), 'youtube'),
				Text::make(__('Whatsapp'), 'whatsapp'),
			]),

			MenuSection::make(__('Business Settings'), [
				Text::make(__('Voucher Value'), 'voucher_value'),
				Number::make(__('Remaining Days'), 'remaining_days'),
				Markdown::make(__('Privacy'), 'privacy')->hideFromIndex(),
			]),
		]);
	}

    /**
     * Register the Nova routes.
     *
     * @return void
     */
    protected function routes()
    {
        Nova::routes()
            ->withAuthenticationRoutes()
            ->withPasswordResetRoutes()
            ->register();
    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     *
     * @return void
     */
    protected function gate()
    {
        Gate::define('viewNova', function ($user) {
            return in_array($user->email, [
                //
            ]);
        });
    }

    /**
     * Get the dashboards that should be listed in the Nova sidebar.
     *
     * @return array
     */
    protected function dashboards()
    {
        return [
            new \App\Nova\Dashboards\Main,
        ];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     *
     * @return array
     */
    public function tools()
    {
        return [
            new \Outl1ne\NovaSettings\NovaSettings,
            new \Badinansoft\LanguageSwitch\LanguageSwitch(),
            new NovaImport,
        ];
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register() {}
}
