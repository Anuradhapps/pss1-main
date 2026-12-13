# API Documentation

All API routes are prefixed with `/api` and configured in `routes/api.php`. Authentication is powered by **Laravel Sanctum** using bearer tokens (`Authorization: Bearer <token>`).

## 1. Authentication Endpoints

### `POST /api/register` (alias: `POST /api/usercreate`)
Registers a new user account and returns a Sanctum token scoped to `['user:read']`.

- **Rate Limit**: `throttle:api-register` (5 requests / minute per IP).
- **Request Body** (`application/json`):
  ```json
  {
    "name": "Field Officer",
    "email": "officer@example.com",
    "password": "StrongPassword123"
  }
  ```
- **Validation Rules**:
  - `name`: required, string, max 255
  - `email`: required, valid email, max 255, unique in `users`
  - `password`: required, string, min 8
- **Responses**:
  - `201 Created`:
    ```json
    {
      "status": true,
      "message": "User created successfully.",
      "token": "<sanctum-plain-text-token>"
    }
    ```
  - `422 Unprocessable Entity`: Standard Laravel JSON validation errors.
  - `429 Too Many Requests`: Rate limit exceeded.

---

### `POST /api/login`
Authenticates an active user and issues a Sanctum token scoped to `['user:read']`.

- **Rate Limit**: `throttle:api-login` (10 requests / minute per email + IP).
- **Request Body** (`application/json`):
  ```json
  {
    "email": "officer@example.com",
    "password": "StrongPassword123"
  }
  ```
- **Responses**:
  - `200 OK`:
    ```json
    {
      "status": true,
      "message": "Login successful.",
      "token": "<sanctum-plain-text-token>"
    }
    ```
  - `401 Unauthorized`:
    ```json
    {
      "status": false,
      "message": "Invalid credentials."
    }
    ```
    *(Returns the same generic message whether the email does not exist, the account is inactive, or the password is invalid.)*

---

## 2. Authenticated Resource Endpoints

### `GET /api/user`
Returns the authenticated user's profile summary.

- **Middleware**: `auth:sanctum`
- **Required Token Ability**: `user:read` (returns `403 Forbidden` if token lacks ability)
- **Response** (`200 OK`):
  ```json
  {
    "name": "Field Officer",
    "email": "officer@example.com"
  }
  ```

---

### `GET /api/all-details`
Returns hierarchically grouped surveillance data organized by **Season → Region → Province → District → ASC → AI Range → Collectors**.

- **Middleware**: `auth:sanctum`
- **Controller**: `App\Http\Controllers\Api\allDetailsController@index`
- **Serialization**: Collector entries are transformed through `App\Http\Resources\CollectorResource` and `App\Http\Resources\UserResource` so internal authentication secrets (`password`, `two_fa_secret_key`, `invite_token`) are never exposed.
- **Response** (`200 OK`):
  ```json
  {
    "data": [
      {
        "season": "2025 Yala",
        "regions": [
          {
            "region": "Provincial",
            "provinces": [
              {
                "province": "Central",
                "districts": [
                  {
                    "district": "Kandy",
                    "asc": [
                      {
                        "asc": "Peradeniya",
                        "ai_ranges": [
                          {
                            "ai_range": "Range A",
                            "collectors": [
                              {
                                "id": 1,
                                "user_id": "uuid",
                                "rice_season_id": 20252025,
                                "phone_no": "0771234567",
                                "village": "Gannoruwa",
                                "rice_variety": "Bg 300",
                                "user": {
                                  "id": "uuid",
                                  "name": "Field Officer",
                                  "email": "officer@example.com",
                                  "is_active": true
                                },
                                "common_data_collect": []
                              }
                            ]
                          }
                        ]
                      }
                    ]
                  }
                ]
              }
            ]
          }
        ]
      }
    ]
  }
  ```

## 3. Error Handling Conventions

- `401 Unauthorized`: Missing, invalid, or revoked Sanctum bearer token, or failed login.
- `403 Forbidden`: Authenticated token lacks required ability (`user:read`).
- `422 Unprocessable Entity`: Request validation failed.
- `429 Too Many Requests`: Rate limiter triggered on login/register/API routes.
- `500 Internal Server Error`: Generic safe error message (`Unable to authenticate.` / `Unable to create account.`) with no stack trace or exception details leaked in responses.
