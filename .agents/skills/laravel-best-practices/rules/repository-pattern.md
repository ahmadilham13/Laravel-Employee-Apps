# Repository Pattern Guidelines

To ensure clean code separation, database abstraction, and testability, this project implements the **Repository Pattern** combined with a **Service Layer**.

Every new database-driven feature must follow this architecture.

---

## Architecture Blueprint

```mermaid
graph TD
    Controller[HTTP Controller] -->|Calls| Service[Business Service]
    Service -->|Injects Contract| Interface[Repository Interface]
    Interface -->|Implemented by| Repository[Eloquent Repository]
    Repository -->|Queries| Model[Eloquent Model]
```

1. **HTTP Controller (`app/Http/Controllers`)**: Keep controllers thin. They should only handle HTTP requests, form validation, and returning responses/views. No business logic or database queries are allowed here.
2. **Service Layer (`app/Services`)**: Houses the business logic of the application. Coordinate operations, call external APIs, calculate data, run database transactions, and hash passwords. Injects Repository Interfaces to fetch and save data.
3. **Repository Interface (`app/Repositories/Interfaces`)**: Defines the data access contract. Declares the signatures of functions available for data queries and persistence.
4. **Eloquent Repository (`app/Repositories/Eloquent`)**: Implements the Repository Interface. Houses the actual Eloquent queries (`User::create()`, `Role::with()->get()`, etc.).

---

## 1. Repository Interface Contract
Place all interfaces in `app/Repositories/Interfaces/`. Define explicit return type declarations.

```php
namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator;
    public function create(array $data): User;
    public function update(User $user, array $data): bool;
    public function delete(User $user): bool;
}
```

## 2. Eloquent Repository Implementation
Place implementations in `app/Repositories/Eloquent/`. Implement the interface. Do not handle password hashing or API calls here.

```php
namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function paginate(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        return User::with('roles')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->paginate($perPage);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }
}
```

## 3. Business Service Layer
Place service classes in `app/Services/`. Inject the Repository Interface in the constructor using property promotion. This is where hashing, transaction processing, and business rules belong.

```php
namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function createUser(array $data): User
    {
        // Business logic belongs here!
        $data['password'] = Hash::make($data['password']);

        return $this->userRepository->create($data);
    }
}
```

## 4. Thin Controller
Inject the Service class in the constructor. Validate requests, call the service, and return redirects or views.

```php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8'],
        ]);

        $this->userService->createUser($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }
}
```

---

## Registering Bindings

Always bind the Repository Interfaces to their concrete Eloquent implementations inside [RepositoryServiceProvider.php](file:///e:/Kerja/ahmadilm/portfolio/program/laravel-herd/employee-apps/app/Providers/RepositoryServiceProvider.php):

```php
$this->app->bind(UserRepositoryInterface::class, UserRepository::class);
```

Ensure `RepositoryServiceProvider::class` is registered inside [providers.php](file:///e:/Kerja/ahmadilm/portfolio/program/laravel-herd/employee-apps/bootstrap/providers.php).
