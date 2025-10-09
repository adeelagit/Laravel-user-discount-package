# Laravel User Discounts Package

A Laravel 8+ package to manage **user-level discounts** with deterministic stacking, usage caps, and audit logging.

---

## ✨ Features

- Assign and revoke discounts to specific users  
- Validate user discount eligibility  
- Apply discounts with stacking and rounding logic  
- Enforce per-user usage limits  
- Log and audit discount usage  
- Fire events on discount assignment, revocation, and application  

---

## 🧩 Installation

1. **Install via Composer**

    ```bash
    composer require adeela/user-discounts
    ```

2. **Register Service Provider (if not auto-discovered)**

    In `config/app.php`:

   ```php
   'providers' => [
       Adeela\UserDiscounts\UserDiscountsServiceProvider::class,
   ],
   ```

3. **Publish Config File**

    ```bash
    php artisan vendor:publish --provider="Adeela\UserDiscounts\UserDiscountsServiceProvider" --tag="config"
    ```
    This creates `config/user-discounts.php`.

4. **Run Migrations (if provided)**

   ```bash
   php artisan migrate
   ```

---

## ⚙️ Configuration

Sample `config/user-discounts.php`:

    ```php
    return [
        'stacking_order' => 'highest_first',
        'max_percentage_cap' => 50,
        'rounding' => 'round',
    ];
    ```

## 🧠 Usage Examples

### 1. Create a Discount

```php
use Adeela\UserDiscounts\Models\Discount;

$discount = Discount::create([
    'code' => 'Save20',
    'name' => 'Save 20%',
    'type'       => 'percentage',
    'value'      => 20,
    'active'     => 1,
    'starts_at'  => now()->subDay(),
    'ends_at'    => now()->addDay(),
]);
```

### 2. Assign Discount to a User

```php
$service = new \Adeela\UserDiscounts\Services\DiscountService();

$user = User::find(1);
$discount = Discount::find(34);

$service->assign($user, $discount);
```

### 4. Apply Discount

```php
$service = new \Adeela\UserDiscounts\Services\DiscountService();
$amount = 100;
$orderRef = 'ORDER-12345';
$user = User::find(1);

$finalAmount = $service->apply($user, $amount, $orderRef);
dd("Final amount after discounts: {$finalAmount}");

```

### 5. Revoke Discount

```php
$service = new \Adeela\UserDiscounts\Services\DiscountService();

$user = User::find(1);
$discount = Discount::find(34);

$service->revoke($user, $discount);
```

---

## 🔔 Events

| Event | Description |
|-------|--------------|
| `DiscountAssigned` | Triggered when a discount is assigned |
| `DiscountRevoked` | Triggered when a discount is revoked |
| `DiscountApplied` | Triggered when a discount is applied |

---

## 🧪 Testing

```bash
vendor/bin/phpunit
```

---