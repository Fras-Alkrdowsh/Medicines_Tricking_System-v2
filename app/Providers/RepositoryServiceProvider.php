<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\Pharmacy\Servies\ServiseRepositoryInterface;
use App\Repository\Pharmacy\Servies\ServiseRepository;
use App\Interfaces\Pharmacy\Category\CategoryRepositoryInterface;
use App\Repository\Pharmacy\Category\CategoryRepository;
use App\Interfaces\Pharmacy\Medicine\MedicineRepositoryInterface;
use App\Repository\Pharmacy\Medicine\MedicineRepository;
use App\Interfaces\Pharmacy\Message\MessageRepositoryInterface;
use App\Repository\Pharmacy\Message\MessageRepository;
use App\Interfaces\Pharmacy\Profile\ProfileRepositoryInterface;
use App\Repository\Pharmacy\Profile\ProfileRepository;
use App\Interfaces\Admin\Message\MessageRepositoryInterface as AdminMessageRepositoryInterface;
use App\Repository\Admin\Message\MessageRepository as AdminMessageRepository;
use App\Interfaces\Admin\Pharmacy\PharmacyRepositoryInterface;
use App\Repository\Admin\Pharmacy\PharmacyRepository;
use App\Interfaces\Admin\Profile\ProfileRepositoryInterface as AdminProfileRepositoryInterface;
use App\Repository\Admin\Profile\ProfileRepository as AdminProfileRepository;
use App\Interfaces\User\Message\MessageRepositoryInterface as UserMessageRepositoryInterface;
use App\Repository\User\Message\MessageRepository as UserMessageRepository;
use App\Interfaces\User\Profile\ProfileRepositoryInterface as UserProfileRepositoryInterface;
use App\Repository\User\Profile\ProfileRepository as UserProfileRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ServiseRepositoryInterface::class, ServiseRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(MedicineRepositoryInterface::class, MedicineRepository::class);
        $this->app->bind(MessageRepositoryInterface::class, MessageRepository::class);
        $this->app->bind(ProfileRepositoryInterface::class, ProfileRepository::class);
        $this->app->bind(AdminMessageRepositoryInterface::class, AdminMessageRepository::class);
        $this->app->bind(PharmacyRepositoryInterface::class, PharmacyRepository::class);
        $this->app->bind(AdminProfileRepositoryInterface::class, AdminProfileRepository::class);
        $this->app->bind(UserMessageRepositoryInterface::class, UserMessageRepository::class);
        $this->app->bind(UserProfileRepositoryInterface::class, UserProfileRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
