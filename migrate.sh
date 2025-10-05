php artisan migrate --path=database/migrations/landlord --database=landlord --seed
php artisan tenants:artisan "migrate:fresh --database=tenant --seed"