# Laravel Vue Passport SPA

A full-stack single-page application (SPA) starter kit featuring **Laravel 12** backend with **Laravel Passport** OAuth2 authentication and a **Vue 3** frontend.

## Tech Stack

### Backend
- **Laravel 12** - PHP framework
- **Laravel Passport** - OAuth2 API authentication
- **SQLite** - Database (configurable)

### Frontend
- **Vue 3** - JavaScript framework (Composition API with `<script setup>`)
- **Vue Router 4** - Client-side routing with navigation guards
- **Pinia** - State management
- **Axios** - HTTP client with interceptors
- **Tailwind CSS 4** - Utility-first CSS framework
- **Vite 7** - Build tool with HMR

## Features

- User Registration with validation
- User Login with Passport token authentication
- Protected Dashboard route
- Automatic token refresh handling
- 401 Unauthorized auto-redirect to login
- Persistent authentication state (localStorage)
- Logout with token revocation

## Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/API/
│   │   │   └── AuthController.php    # Auth endpoints
│   │   ├── Requests/
│   │   │   ├── LoginRequest.php      # Login validation
│   │   │   └── RegisterRequest.php   # Registration validation
│   │   └── Resources/
│   │       └── UserResource.php      # User API resource
│   └── Models/
│       └── User.php                  # User model with HasApiTokens
├── resources/js/
│   ├── components/
│   │   ├── Login.vue                 # Login page
│   │   ├── Register.vue              # Registration page
│   │   └── Dashboard.vue             # Protected dashboard
│   ├── router/
│   │   └── index.js                  # Vue Router with auth guards
│   ├── services/
│   │   └── api.js                    # API request helper
│   ├── stores/
│   │   └── auth.js                   # Pinia auth store
│   ├── axios.js                      # Axios instance with interceptors
│   ├── app.js                        # Vue app entry point
│   └── App.vue                       # Root component
└── routes/
    └── api.php                       # API routes
```

## API Endpoints

| Method | Endpoint       | Description              | Auth Required |
|--------|----------------|--------------------------|---------------|
| POST   | `/api/register`| Register a new user      | No            |
| POST   | `/api/login`   | Login and get token      | No            |
| GET    | `/api/user`    | Get authenticated user   | Yes           |
| POST   | `/api/logout`  | Revoke token and logout  | Yes           |

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- npm

### Quick Setup

```bash
# Clone the repository
git clone <repository-url>
cd laravel-vue-passport

# Run the setup script (installs dependencies, generates keys, runs migrations)
composer setup
```

### Manual Setup

```bash
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Install Passport (generates encryption keys)
php artisan passport:install

# Install Node dependencies
npm install

# Build frontend assets
npm run build
```

## Development

Start all development servers concurrently:

```bash
composer dev
```

This runs:
- Laravel development server (`php artisan serve`)
- Queue worker (`php artisan queue:listen`)
- Log viewer (`php artisan pail`)
- Vite dev server (`npm run dev`)

Or run them individually:

```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Vite dev server
npm run dev
```

## Configuration

### Environment Variables

Key `.env` variables for Passport:

```env
PASSPORT_PERSONAL_ACCESS_CLIENT_ID=
PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET=
```

These are auto-generated when running `php artisan passport:install`.

### Database

Default configuration uses SQLite. To use MySQL/PostgreSQL, update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## Testing

```bash
composer test
```

## Production Build

```bash
npm run build
```

## Authentication Flow

1. **Registration**: User submits name, email, password -> Server creates user and returns Passport token
2. **Login**: User submits credentials -> Server validates and returns Passport token
3. **Token Storage**: Frontend stores token in localStorage
4. **Authenticated Requests**: Axios interceptor adds `Authorization: Bearer <token>` header
5. **Route Protection**: Vue Router guards check auth state before navigation
6. **Logout**: Server revokes token, frontend clears localStorage

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
