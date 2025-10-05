# Chat

## How to install
- Copy The Module To Your Project
- Enable The Module
```shell
php artisan module:enable MODULE_NAME
```

- Copy `GeneralHelper.php` file from `Modules/GeneralHelper`
- Copy `Helpers` Directory located in `app` directory
- Copy `Services` Directory located in `app` directory
- Copy `Traits` Directory located in `app` directory
- Copy `lang` Directory located in base directory
- Include The `translator.php` in composer.json
```json
{
  "autoload": {
    "files": [
      "app/Helpers/translator.php"
    ]
  }
}

```
- Check the route from `Modules/Chat/Providers/RouteServiceProvider` in apiRoutes
```php
     protected function mapApiRoutes()
    {
        Route::prefix('api/chat') // configure that
            ->middleware('api')
            ->namespace($this->moduleNamespace)
            ->group(module_path('Chat', '/Routes/api.php'));
    }
```
- Open `config/database.php` and change strict to false
```php
'mysql' => [
            ...
            'strict' => false,
        ],
```
### Module Dependencies
- `Spatie Media Library package` [HERE](https://spatie.be/docs/laravel-medialibrary/v10/installation-setup)

### Important Functions
- Move That Code To `User` Model
```php
    public function avatar(): MorphMany
    {
        return $this
            ->media()
            ->where('collection_name', 'users')
            ->select(['id', 'model_id', 'disk', 'file_name']);
    }
    
    public function scopeWithAvatar($query)
    {
        return $query->with('avatar');
    }
    
    public function scopeWhereActive($query)
    {
        return $query->whereStatus(UserHelper::activeStatus());
    }
```
- Enable Client Events in Pusher

- Enable `BroadcastServiceProvider` in `config/app.php` file
```php
'providers' => ServiceProvider::defaultProviders()->merge([
        /*
         * Package Service Providers...
         */

        /*
         * Application Service Providers...
         */
        ...
        
        App\Providers\BroadcastServiceProvider::class,
        
    ])->toArray(),
```
- Open `App/Providers/BroadcastServiceProvider`
```php
     /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        require base_path('routes/channels.php');
        require base_path('Modules/Chat/Routes/channels.php');
    }
```
- Open `routes/api.php` and prepare broadcast routes
```php
Braodcast::route(['middleware' => 'auth:sanctum']);
```

- Install Pusher
```shell
composer require pusher/pusher-php-server
```

- `.env`
```dotenv
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=YOUR_APP_ID
PUSHER_APP_KEY=APP_KEY
PUSHER_APP_SECRET=APP_SECRET
PUSHER_APP_CLUSTER=APP_CLUSTER
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
```

- `app/Models/User.php` Or Your Module You Want To Integrate Chat With Must Implement Those Interfaces
```php
class User extends Authenticatable implements HasMedia, ChatInterface
{
    use InteractsWithMedia, ChatTrait, PaginationTrait;

    public function avatar(): MorphMany
    {
        return $this
            ->media()
            ->where('collection_name', 'users')
            ->select(['id', 'model_id', 'disk', 'file_name']);
    }
}
```

- Don't Forget To Make Changes To `Modules/Chat/Helpers/ChatHelper` To The User Module You Want To Use

### Channels, Events
- `private-chat.{$loggedUserID}`
  - Events
    - `UserChatEvent` To Get The Changed Chat After Storing , Deleting Message
    - `MessageSentEvent` When You Send A Message Notify The Other User With That Message
    - `MessageDeleted` When Message Deleted Notify The Other User
    
- 
- `presence-chat`
    - This Channel Is Used To Handle Client Events
    - Events
        - `pusher:member_added` Handle When The User Connect To The Channel (Go Online)
        - `pusher:member_removed` Handle When The User Disconnect (Go Offline)

### General Event
- `client-typing` We Use The Event To Handle When User Is Typing Or Not

### To Test That Out
```javascript

Pusher.logToConsole = true;

const token = "4|5Sije6cm65PEnHqYWSnjdvYttMqxjWXnPj9WKDaq",
        PUBLIC_KEY = '0f9e7369a2038f4c4b3f',
        CLUSTER ='mt1',
        AUTH_ENDPOINT = 'http://modules.test/api/broadcasting/auth',
        CHANNEL_NAME = `private-chat.2`;
        EVENT_NAME = "MessageSentEvent";
        
let pusher = new Pusher(PUBLIC_KEY, {
    cluster: CLUSTER,
    encrypted: true,
    authEndpoint: AUTH_ENDPOINT,
    auth: {
        headers: {
            "Authorization": `Bearer ${token}`,

        }
    },
});

let channel = pusher.subscribe(CHANNEL_NAME);

let channel2 = 'presence-chat';

channel.bind(EVENT_NAME, function (data) {
    console.log(data);
});

channel.bind('UserChatEvent', function(newChat){
    console.log(newChat);
})

channel.bind('pusher:member_removed', function(member){
    console.log('a user has left now !')
    
    console.log(member);
})

channel.bind('pusher:member_added', function(member){
    console.log('User Is Online')
    
    console.log(member);
})

channel.bind('client-typing', function(data){
    console.log(data);
})


channel.trigger('client-typing', {
   "fromUser": 1,
   "to": 2,
   'isTyping': true,
})
```
