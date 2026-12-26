# Navix

Navix is a lightweight Laravel package for defining, organizing, and retrieving navigation menus with a simple, fluent API.

With Navix, you can easily create and manage navigation menus for different parts of your application, including admin panels, user dashboards, and the main application interface. It supports multiple navigation batches, nested menu items, icons, badges, URLs, named routes, and query parameters.

Navix also provides a simple way to search for menu items by label, including items nested inside groups.

## Features

- **Multiple Navigation Batches:** Organize menus for different areas of your application.
- **Nested Menu Items:** Create groups and subgroups with support for deeply nested navigation.
- **Fluent API:** Define menu items using a clean, chainable syntax.
- **Custom Icons:** Associate icon names with navigation items.
- **Badges:** Add badges to display counts or other labels.
- **Flexible URLs:** Configure URLs with query strings and additional parameters.
- **Recursive Search:** Search for menu items by label, including nested items.
- **Easy Integration:** Retrieve navigation data and render it using Blade or your preferred frontend approach.

## Preview

![Navix Preview](docs/navix.png)

## Installation

Install Navix using Composer:

```bash
composer require abolaradev/navix
```

Next, run the installation command:

```bash
php artisan navix:install
```

This command creates the navigation definition file at `routes/navix.php`, where you can configure your application's navigation menus.

## Defining Navigation Menus

Navix organizes navigation menus into **batches**. Each batch represents a separate navigation menu for a specific area of your application, such as the admin panel, user dashboard, or main application.

Open `routes/navix.php` and define your batches:

```php
use Abolaradev\Navix\Facades\Navix;

Navix::batch('app', function () {
    // Define application navigation items.
});

Navix::batch('dashboard', function () {
    // Define dashboard navigation items.
});
```

You can create as many batches as your application needs. Each batch has a unique name that you can use later to retrieve its navigation items.

## Creating Navigation Items

To create a navigation item, use the `label()` method to set its name and optionally configure its icon, URL, route, and badge.

Navigation items are automatically registered in the current batch or parent group when `label()` is called.

```php
Navix::batch('dashboard', function () {
    Navix::label('Dashboard')
        ->icon('layout-dashboard')
        ->url('/dashboard');
});
```

You can define multiple navigation items within the same batch:

```php
Navix::batch('dashboard', function () {
    Navix::label('Dashboard')
        ->icon('layout-dashboard')
        ->route('dashboard');

    Navix::label('Products')
        ->icon('package')
        ->route('products.index');

    Navix::label('Orders')
        ->icon('shopping-bag')
        ->badge(12)
        ->url('/orders');
});
```

### Available Configuration Methods

| Method | Description |
| --- | --- |
| `label(string $label)` | Creates and registers a navigation item with the given label. |
| `icon(string $icon)` | Sets the icon name. |
| `badge(string\|int $badge)` | Sets a badge value. |
| `url(string $path, array $query = [], array $parameters = [])` | Configures the URL, query string, and additional parameters. |
| `route(string $name)` | Configures the URL using a Laravel named route. |
| `group(Closure $callback)` | Defines nested navigation items within the current item. |

## Configuring URLs

The `url()` method accepts three arguments:

1. **Path:** The URL path.
2. **Query:** An associative array of query string parameters.
3. **Parameters:** Additional parameters passed to Laravel's URL query builder.

### Basic URL

```php
Navix::label('Products')
    ->icon('package')
    ->url('/products');
```

### URL with Query Parameters

```php
Navix::label('Latest Products')
    ->icon('package')
    ->url('/products', [
        'sort' => 'latest',
        'page' => 2,
    ]);
```

## Configuring Named Routes

Use the `route()` method to link a navigation item to a named route defined in your Laravel application.

```php
Navix::label('Dashboard')
    ->icon('layout-dashboard')
    ->route('dashboard');
```

For example, if your application defines the following routes:

```php
use Illuminate\Support\Facades\Route;

Route::view('/dashboard', 'dashboard')->name('dashboard');

Route::view('/products', 'products')->name('products.index');
```

You can reference them directly in your navigation batch:

```php
Navix::batch('dashboard', function () {
    Navix::label('Dashboard')
        ->icon('layout-dashboard')
        ->route('dashboard');

    Navix::label('Products')
        ->icon('package')
        ->route('products.index');
});
```

The configured route URL is stored separately from URLs defined using `url()`. You can access it through `getRoute()` and check its existence using `hasRoute()`.

## Nested Navigation Items

Use the `group()` method to create a group containing nested navigation items. It accepts a callback in which you define the group's children.

Both groups and their children are registered automatically.

```php
Navix::batch('dashboard', function () {
    Navix::label('Orders')
        ->icon('shopping-bag')
        ->badge(12)
        ->group(function () {
            Navix::label('All Orders')
                ->icon('clipboard-list')
                ->url('/orders', ['status' => 'all', 'per_page' => 20]);

            Navix::label('Pending Orders')
                ->icon('clock')
                ->badge(5)
                ->url('/orders/pending', ['sort' => 'oldest']);

            Navix::label('Processing Orders')
                ->icon('refresh-cw')
                ->badge(7)
                ->url('/orders/processing');
        });
});
```

You can nest `group()` calls inside other groups to create navigation structures with multiple levels.

```php
Navix::batch('dashboard', function () {
    Navix::label('Settings')
        ->icon('settings')
        ->group(function () {
            Navix::label('General')
                ->icon('sliders')
                ->route('settings.general');

            Navix::label('Administration')
                ->icon('shield')
                ->group(function () {
                    Navix::label('Admins')
                        ->icon('users')
                        ->route('admins.index');

                    Navix::label('Roles')
                        ->icon('key')
                        ->route('roles.index');
                });
        });
});
```

## Retrieving Navigation Items

Navix provides the `navix()` helper function to retrieve navigation items from a batch.

```php
$items = navix('dashboard');
```

The helper accepts two arguments:

- **Batch:** The name of the navigation batch to retrieve.
- **Search (optional):** A label or partial label to search for within that batch.

The helper returns a `NavixCollection` containing the matching navigation items. Each item is also represented by a `NavixCollection` instance.

### Accessing Navigation Items

You can iterate over the returned collection and access each item's properties through the provided methods.

```blade
@foreach (navix('dashboard') as $item)
    <a href="{{ $item->getUrl() }}">
        {{ $item->getLabel() }}
    </a>
@endforeach
```

For navigation items configured using named routes, use `getRoute()`:

```blade
@foreach (navix('dashboard') as $item)
    @if ($item->hasRoute())
        <a href="{{ $item->getRoute() }}">
            {{ $item->getLabel() }}
        </a>
    @elseif ($item->hasUrl())
        <a href="{{ $item->getUrl() }}">
            {{ $item->getLabel() }}
        </a>
    @endif
@endforeach
```

### Searching Navigation Items

Pass a search term as the second argument to search for matching labels:

```php
$items = navix('dashboard', 'Orders');
```

The search is case-insensitive and supports nested navigation items. When a nested item matches, its parent group can be retained so that the navigation hierarchy remains accessible.

Navix provides the navigation data; you can decide how to display search results in your application.

## NavixCollection

`NavixCollection` extends Laravel's `Illuminate\Support\Collection` and provides convenient methods for accessing navigation item properties and checking whether they exist.

### Getter Methods

| Method | Return Type | Description |
| --- | --- | --- |
| `getLabel()` | `string` | Returns the item's label. |
| `getIcon()` | `string` | Returns the item's icon name. |
| `getBadge()` | `string` | Returns the item's badge value. |
| `getUrl()` | `string` | Returns the item's URL. |
| `getRoute()` | `string` | Returns the item's named route URL. |
| `getSubItems()` | `NavixCollection` | Returns the item's nested navigation items. |

### Existence Methods

Use the `has` methods to check whether a navigation item contains a particular property before accessing it.

| Method | Return Type | Description |
| --- | --- | --- |
| `hasLabel()` | `bool` | Determines whether the item has a label. |
| `hasIcon()` | `bool` | Determines whether the item has an icon. |
| `hasBadge()` | `bool` | Determines whether the item has a badge. |
| `hasUrl()` | `bool` | Determines whether the item has a URL. |
| `hasRoute()` | `bool` | Determines whether the item has a route. |
| `hasSubItems()` | `bool` | Determines whether the item has nested items. |

### Example

```php
$items = navix('dashboard');

foreach ($items as $item) {
    if ($item->hasLabel()) {
        echo $item->getLabel();
    }

    if ($item->hasIcon()) {
        echo $item->getIcon();
    }

    if ($item->hasBadge()) {
        echo $item->getBadge();
    }

    if ($item->hasUrl()) {
        echo $item->getUrl();
    }

    if ($item->hasRoute()) {
        echo $item->getRoute();
    }

    if ($item->hasSubItems()) {
        $subItems = $item->getSubItems();
    }
}
```

---

If you find this package useful, please don't forget to give it a ⭐ on GitHub. ❤️

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) for information on how to report security vulnerabilities.

## Credits

- [abolaradev](https://github.com/abolaradev)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.