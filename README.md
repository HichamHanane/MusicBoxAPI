# MusicBoxAPI

MusicBoxAPI is a RESTful API built with Laravel for managing a music library. It supports user authentication, artist, album, and song management, and is designed to be consumed by a frontend application (such as React or Vue).

## Features

- **User Authentication** (Register, Login, Logout, Password Reset, Email Verification)
- **Artist Management** (CRUD, filter by genre)
- **Album Management** (CRUD, pagination)
- **Song Management** (CRUD, search, pagination)
- **CORS support** for frontend integration
- **API Documentation** via Swagger/OpenAPI

## Getting Started

### Prerequisites

- PHP >= 8.1
- Composer
- MySQL or other supported database
- Node.js & npm (for frontend, optional)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/MusicBoxAPI.git
   cd MusicBoxAPI
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Copy and configure environment**
   ```bash
   cp .env.example .env
   # Edit .env with your DB and app settings
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **(Optional) Seed the database**
   ```bash
   php artisan db:seed
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

### API Documentation

- The API is documented using Swagger/OpenAPI.
- Access the Swagger UI at:  
  ```
  http://localhost:8000/docs
  ```
  *(URL may vary depending on your setup)*

### API Endpoints

#### Authentication

- `POST /api/register` — Register a new user
- `POST /api/login` — Login
- `POST /api/logout` — Logout (requires authentication)
- `POST /api/forgot-password` — Request password reset
- `POST /api/reset-password` — Reset password
- `GET /api/verify-email/{id}/{hash}` — Verify email
- `POST /api/email/verification-notification` — Resend verification

#### Artists

- `GET /api/artists` — List artists (filter by genre)
- `POST /api/artists` — Create artist
- `GET /api/artists/{artist}` — Get artist details
- `PUT /api/artists/{artist}` — Update artist
- `DELETE /api/artists/{artist}` — Delete artist

#### Albums

- `GET /api/albums` — List albums
- `POST /api/albums` — Create album
- `GET /api/albums/{album}` — Get album details
- `PUT /api/albums/{album}` — Update album
- `DELETE /api/albums/{album}` — Delete album

#### Songs

- `GET /api/songs` — List/search songs
- `POST /api/songs` — Create song
- `GET /api/songs/{song}` — Get song details
- `PUT /api/songs/{song}` — Update song
- `DELETE /api/songs/{song}` — Delete song

### CORS Configuration

- The API is configured to allow requests from your frontend (see `config/cors.php`).
- Update `allowed_origins` in `config/cors.php` if your frontend runs on a different URL.

### Testing

To run tests:
```bash
php artisan test
```

## Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you would like to change.

